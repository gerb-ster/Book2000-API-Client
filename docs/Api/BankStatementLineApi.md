# Book2000\ApiClient\BankStatementLineApi



All URIs are relative to http://book2000.ootw.development/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**bankStatementLineAssign()**](BankStatementLineApi.md#bankStatementLineAssign) | **PUT** /bank-statement-lines/{line}/transaction |  |
| [**bankStatementLineCreateTransaction()**](BankStatementLineApi.md#bankStatementLineCreateTransaction) | **POST** /bank-statement-lines/{line}/transaction |  |
| [**bankStatementLineIndex()**](BankStatementLineApi.md#bankStatementLineIndex) | **GET** /bank-statement-lines |  |
| [**bankStatementLineShow()**](BankStatementLineApi.md#bankStatementLineShow) | **GET** /bank-statement-lines/{line} |  |


## `bankStatementLineAssign()`

```php
bankStatementLineAssign($line, $bank_statement_line_assign_request): \Book2000\ApiClient\Model\BankStatementLineShow200Response
```



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: http
$config = Book2000\ApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Book2000\ApiClient\Api\BankStatementLineApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$line = 'line_example'; // string | The line UUID
$bank_statement_line_assign_request = new \Book2000\ApiClient\Model\BankStatementLineAssignRequest(); // \Book2000\ApiClient\Model\BankStatementLineAssignRequest

try {
    $result = $apiInstance->bankStatementLineAssign($line, $bank_statement_line_assign_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BankStatementLineApi->bankStatementLineAssign: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **line** | **string**| The line UUID | |
| **bank_statement_line_assign_request** | [**\Book2000\ApiClient\Model\BankStatementLineAssignRequest**](../Model/BankStatementLineAssignRequest.md)|  | |

### Return type

[**\Book2000\ApiClient\Model\BankStatementLineShow200Response**](../Model/BankStatementLineShow200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `bankStatementLineCreateTransaction()`

```php
bankStatementLineCreateTransaction($line, $bank_statement_line_create_transaction_request): \Book2000\ApiClient\Model\BankStatementLineShow200Response
```



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: http
$config = Book2000\ApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Book2000\ApiClient\Api\BankStatementLineApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$line = 'line_example'; // string | The line UUID
$bank_statement_line_create_transaction_request = new \Book2000\ApiClient\Model\BankStatementLineCreateTransactionRequest(); // \Book2000\ApiClient\Model\BankStatementLineCreateTransactionRequest

try {
    $result = $apiInstance->bankStatementLineCreateTransaction($line, $bank_statement_line_create_transaction_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BankStatementLineApi->bankStatementLineCreateTransaction: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **line** | **string**| The line UUID | |
| **bank_statement_line_create_transaction_request** | [**\Book2000\ApiClient\Model\BankStatementLineCreateTransactionRequest**](../Model/BankStatementLineCreateTransactionRequest.md)|  | |

### Return type

[**\Book2000\ApiClient\Model\BankStatementLineShow200Response**](../Model/BankStatementLineShow200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `bankStatementLineIndex()`

```php
bankStatementLineIndex($page, $per_page, $statement_uuid, $status, $date_from, $date_to, $search, $contentType, $transaction_uuid): \Book2000\ApiClient\Model\BankStatementLineIndex200Response
```

Use the named argument `transaction_uuid` to retrieve bank lines linked to a transaction. The response is paginated.

### Example

```php
$config = (new \Book2000\ApiClient\Configuration())
    ->setHost($book2000ApiUrl)
    ->setAccessToken($token);
$api = new \Book2000\ApiClient\Api\BankStatementLineApi(config: $config);

$bankLines = [];
$page = 1;

do {
    $data = $api->bankStatementLineIndex(
        page: $page,
        per_page: 100,
        transaction_uuid: $transactionUuid,
    )->getData();

    foreach ($data->getItems() as $bankLine) {
        $bankLines[] = $bankLine;
    }

    $page++;
} while ($page <= $data->getLastPage());
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page** | **int**|  | [optional] |
| **per_page** | **int**|  | [optional] |
| **statement_uuid** | **string**|  | [optional] |
| **status** | [**\Book2000\ApiClient\Model\BankStatementLineStatus**](../Model/BankStatementLineStatus.md)|  | [optional] |
| **date_from** | **\DateTime**|  | [optional] |
| **date_to** | **\DateTime**|  | [optional] |
| **search** | **string**|  | [optional] |
| **contentType** | **string** | Request content type. Defaults to `application/json`. | [optional] |
| **transaction_uuid** | **string** | UUID of the transaction linked to the bank lines. | [optional] |

### Return type

[**\Book2000\ApiClient\Model\BankStatementLineIndex200Response**](../Model/BankStatementLineIndex200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `bankStatementLineShow()`

```php
bankStatementLineShow($line): \Book2000\ApiClient\Model\BankStatementLineShow200Response
```



### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: http
$config = Book2000\ApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Book2000\ApiClient\Api\BankStatementLineApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$line = 'line_example'; // string | The line UUID

try {
    $result = $apiInstance->bankStatementLineShow($line);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BankStatementLineApi->bankStatementLineShow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **line** | **string**| The line UUID | |

### Return type

[**\Book2000\ApiClient\Model\BankStatementLineShow200Response**](../Model/BankStatementLineShow200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
