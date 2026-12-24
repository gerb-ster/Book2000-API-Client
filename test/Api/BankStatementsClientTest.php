<?php

namespace Book2000\ApiClient\Test\Api;

use Book2000\ApiClient\Api\BankStatementApi;
use Book2000\ApiClient\Api\BankStatementLineApi;
use Book2000\ApiClient\ApiException;
use Book2000\ApiClient\Configuration;
use Book2000\ApiClient\Model\BankStatementLineAssignRequest;
use Book2000\ApiClient\Model\BankStatementLineCreateTransactionRequest;
use Book2000\ApiClient\Model\BankStatementLineStatus;
use Book2000\ApiClient\Model\TransactionTemplate;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use SplFileObject;

class BankStatementsClientTest extends TestCase
{
    private const STATEMENT_UUID = '00000000-0000-4000-8000-000000000001';
    private const LINE_UUID = '00000000-0000-4000-8000-000000000002';
    private const TRANSACTION_UUID = '00000000-0000-4000-8000-000000000003';

    private array $history = [];

    public function testUploadSendsTheFileAsMultipartWithBearerAuthentication(): void
    {
        $statement = [
            'uuid' => self::STATEMENT_UUID,
            'name' => 'December',
            'number' => 'BS00001',
            'iban' => 'NL00TEST0123456789',
            'statement_number' => null,
            'opening_balance_cents' => 100,
            'closing_balance_cents' => 1350,
        ];
        $api = new BankStatementApi($this->client($this->response([$statement])), $this->configuration());
        $path = tempnam(sys_get_temp_dir(), 'bank-statement-');
        $xml = '<Document><BkToCstmrStmt/></Document>';

        try {
            file_put_contents($path, $xml);
            $result = $api->bankStatementStore('December', new SplFileObject($path));
        } finally {
            unlink($path);
        }

        self::assertSame(self::STATEMENT_UUID, $result->getData()[0]->getUuid());
        self::assertSame(1350, $result->getData()[0]->getClosingBalanceCents());
        $request = $this->history[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/api/bank-statements', $request->getUri()->getPath());
        self::assertSame('Bearer test-token', $request->getHeaderLine('Authorization'));
        self::assertStringContainsString('multipart/form-data; boundary=', $request->getHeaderLine('Content-Type'));
        self::assertStringContainsString('name="name"', (string) $request->getBody());
        self::assertStringContainsString('name="xml_file"; filename=', (string) $request->getBody());
        self::assertStringContainsString($xml, (string) $request->getBody());
    }

    public function testListAndDetailsDeserializeAnUnlinkedLine(): void
    {
        $line = $this->line();
        $api = new BankStatementLineApi($this->client(
            $this->response(['items' => [$line], 'page' => 1, 'per_page' => 10, 'total' => 1, 'last_page' => 1]),
            $this->response($line)
        ), $this->configuration());

        $page = $api->bankStatementLineIndex(per_page: 10, statement_uuid: self::STATEMENT_UUID, status: BankStatementLineStatus::_NEW);
        $detail = $api->bankStatementLineShow(self::LINE_UUID)->getData();

        self::assertSame(1, $page->getData()->getTotal());
        self::assertSame(self::LINE_UUID, $page->getData()->getItems()[0]->getUuid());
        self::assertSame(self::STATEMENT_UUID, $detail->getStatement()->getUuid());
        self::assertSame(-1250, $detail->getAmountCents());
        self::assertSame('BANK-123', $detail->getBankTransactionId());
        self::assertNull($detail->getTransaction());
        self::assertStringContainsString('per_page=10', $this->history[0]['request']->getUri()->getQuery());
        self::assertStringContainsString('status=new', $this->history[0]['request']->getUri()->getQuery());
        self::assertStringContainsString('statement_uuid=' . self::STATEMENT_UUID, $this->history[0]['request']->getUri()->getQuery());
        self::assertSame('/api/bank-statement-lines/' . self::LINE_UUID, $this->history[1]['request']->getUri()->getPath());
    }

    public function testTransactionFilterIsSentOnEveryPageAndKeepsExistingArguments(): void
    {
        $line = array_replace($this->line(), [
            'status' => 'processed',
            'transaction' => ['uuid' => self::TRANSACTION_UUID, 'number' => 'T00001'],
        ]);
        $secondLine = array_replace($line, ['uuid' => '00000000-0000-4000-8000-000000000004']);
        $api = new BankStatementLineApi($this->client(
            $this->response(['items' => [$line], 'page' => 1, 'per_page' => 1, 'total' => 2, 'last_page' => 2]),
            $this->response(['items' => [$secondLine], 'page' => 2, 'per_page' => 1, 'total' => 2, 'last_page' => 2])
        ), $this->configuration());

        $first = $api->bankStatementLineIndex(page: 1, per_page: 1, transaction_uuid: self::TRANSACTION_UUID);
        $second = $api->bankStatementLineIndexAsync(page: 2, per_page: 1, transaction_uuid: self::TRANSACTION_UUID)->wait();

        self::assertSame(2, $first->getData()->getLastPage());
        self::assertSame(self::LINE_UUID, $first->getData()->getItems()[0]->getUuid());
        self::assertSame($secondLine['uuid'], $second->getData()->getItems()[0]->getUuid());

        foreach ($this->history as $index => $entry) {
            parse_str($entry['request']->getUri()->getQuery(), $filters);
            self::assertSame((string) ($index + 1), $filters['page']);
            self::assertSame(self::TRANSACTION_UUID, $filters['transaction_uuid']);
        }

        $request = $api->bankStatementLineIndexRequest(3, 10, self::STATEMENT_UUID, null, null, null, 'text', 'application/json');
        parse_str($request->getUri()->getQuery(), $filters);
        self::assertSame(['page' => '3', 'per_page' => '10', 'statement_uuid' => self::STATEMENT_UUID, 'search' => 'text'], $filters);
        self::assertSame('application/json', $request->getHeaderLine('Content-Type'));
    }

    public function testAssignAndCreateSendDifferentMethodsAndBodies(): void
    {
        $line = array_replace($this->line(), [
            'status' => 'processed',
            'transaction' => ['uuid' => self::TRANSACTION_UUID, 'number' => 'T00001'],
        ]);
        $api = new BankStatementLineApi($this->client($this->response($line), $this->response($line)), $this->configuration());

        $assigned = $api->bankStatementLineAssign(self::LINE_UUID, new BankStatementLineAssignRequest([
            'transaction_uuid' => self::TRANSACTION_UUID,
        ]));
        $created = $api->bankStatementLineCreateTransaction(self::LINE_UUID, new BankStatementLineCreateTransactionRequest([
            'template' => TransactionTemplate::OTHER,
            'ledger_code' => '1200',
            'contra_ledger_code' => '4500',
        ]));

        self::assertSame(self::TRANSACTION_UUID, $assigned->getData()->getTransaction()->getUuid());
        self::assertSame('processed', $created->getData()->getStatus());

        $assign = $this->history[0]['request'];
        $create = $this->history[1]['request'];
        self::assertSame('PUT', $assign->getMethod());
        self::assertSame('POST', $create->getMethod());
        self::assertSame('/api/bank-statement-lines/' . self::LINE_UUID . '/transaction', $assign->getUri()->getPath());
        self::assertSame($assign->getUri()->getPath(), $create->getUri()->getPath());
        self::assertSame(['transaction_uuid' => self::TRANSACTION_UUID], json_decode((string) $assign->getBody(), true));
        self::assertSame([
            'template' => TransactionTemplate::OTHER,
            'ledger_code' => '1200',
            'contra_ledger_code' => '4500',
        ], json_decode((string) $create->getBody(), true));
    }

    public function testBookingConflictIsExposedAsAnApiException(): void
    {
        $api = new BankStatementLineApi(
            $this->client(new Response(409, ['Content-Type' => 'application/json'], '{"message":"Already processed."}')),
            $this->configuration()
        );

        $this->expectException(ApiException::class);
        $this->expectExceptionCode(409);
        $api->bankStatementLineCreateTransaction(self::LINE_UUID, new BankStatementLineCreateTransactionRequest([
            'template' => TransactionTemplate::PRIVATE_WITHDRAWAL,
        ]));
    }

    public function testBulkActionsSendSelectionsAndDeserializeUpdatedLines(): void
    {
        $line = array_replace($this->line(), ['status' => 'processed', 'transaction' => ['uuid' => self::TRANSACTION_UUID, 'number' => 'T00001']]);
        $api = new BankStatementLineApi($this->client($this->response([$line]), $this->response([$line])), $this->configuration());
        $status = $api->bankStatementLineBulkChangeStatus(new \Book2000\ApiClient\Model\BankStatementLineBulkChangeStatusRequest([
            'items' => [self::LINE_UUID], 'status' => 'ignored',
        ]));
        $created = $api->bankStatementLineBulkCreateTransactions(new \Book2000\ApiClient\Model\BankStatementLineBulkCreateTransactionsRequest([
            'items' => [self::LINE_UUID], 'template' => 'privateContribution',
        ]));
        self::assertSame(self::LINE_UUID, $status->getData()[0]->getUuid());
        self::assertSame(self::TRANSACTION_UUID, $created->getData()[0]->getTransaction()->getUuid());
        foreach ($this->history as $entry) {
            self::assertSame('Bearer test-token', $entry['request']->getHeaderLine('Authorization'));
        }
        self::assertSame('PATCH', $this->history[0]['request']->getMethod());
        self::assertSame('/api/bank-statement-lines/bulk/status', $this->history[0]['request']->getUri()->getPath());
        self::assertSame(['items' => [self::LINE_UUID], 'status' => 'ignored'], json_decode((string) $this->history[0]['request']->getBody(), true));
        self::assertSame('POST', $this->history[1]['request']->getMethod());
        self::assertSame('/api/bank-statement-lines/bulk/transactions', $this->history[1]['request']->getUri()->getPath());
        self::assertSame(['items' => [self::LINE_UUID], 'template' => 'privateContribution'], json_decode((string) $this->history[1]['request']->getBody(), true));
    }

    private function configuration(): Configuration
    {
        return (new Configuration())->setHost('http://book2000.example/api')->setAccessToken('test-token');
    }

    private function client(Response ...$responses): Client
    {
        $handler = HandlerStack::create(new MockHandler($responses));
        $handler->push(Middleware::history($this->history));

        return new Client(['handler' => $handler]);
    }

    private function response(array $data): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'], json_encode([
            'success' => true,
            'data' => $data,
            'message' => 'OK',
        ], JSON_THROW_ON_ERROR));
    }

    private function line(): array
    {
        return [
            'uuid' => self::LINE_UUID,
            'number' => 'BS00001.L001',
            'status' => 'new',
            'bank_transaction_id' => 'BANK-123',
            'transaction_code' => null,
            'amount_cents' => -1250,
            'counterparty_name' => null,
            'counterparty_iban' => null,
            'description' => 'Test payment',
            'booking_date' => '2026-12-10',
            'value_date' => null,
            'statement' => [
                'uuid' => self::STATEMENT_UUID,
                'number' => 'BS00001',
                'name' => 'December',
                'iban' => 'NL00TEST0123456789',
                'statement_number' => null,
            ],
            'transaction' => null,
        ];
    }
}
