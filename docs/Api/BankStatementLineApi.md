# Book2000\ApiClient\BankStatementLineApi



All URIs are relative to http://book2000.ootw.development/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**bankStatementLineAssign()**](BankStatementLineApi.md#bankStatementLineAssign) | **PUT** /bank-statement-lines/{line}/transaction | Associate the UUID of an existing transaction and return the processed line |
| [**bankStatementLineBulkChangeStatus()**](BankStatementLineApi.md#bankStatementLineBulkChangeStatus) | **PATCH** /bank-statement-lines/bulk/status | Change the status of up to 100 selected bank lines atomically |
| [**bankStatementLineBulkCreateTransactions()**](BankStatementLineApi.md#bankStatementLineBulkCreateTransactions) | **POST** /bank-statement-lines/bulk/transactions | Create a transaction for each selected bank line atomically using one template |
| [**bankStatementLineCreateTransaction()**](BankStatementLineApi.md#bankStatementLineCreateTransaction) | **POST** /bank-statement-lines/{line}/transaction | Post a new transaction using the selected template and the bank line’s amount and booking date |
| [**bankStatementLineIndex()**](BankStatementLineApi.md#bankStatementLineIndex) | **GET** /bank-statement-lines | List bank lines by booking date and ID, optionally filtered by transaction UUID |
| [**bankStatementLineShow()**](BankStatementLineApi.md#bankStatementLineShow) | **GET** /bank-statement-lines/{line} | Return a bank line and its statement and transaction references |


## `bankStatementLineAssign()`

```php
bankStatementLineAssign($line, $bank_statement_line_assign_request): \Book2000\ApiClient\Model\BankStatementLineShow200Response
```

Associate the UUID of an existing transaction and return the processed line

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

## `bankStatementLineBulkChangeStatus()`

```php
bankStatementLineBulkChangeStatus($bank_statement_line_bulk_change_status_request): \Book2000\ApiClient\Model\BankStatementLineBulkChangeStatus200Response
```

Change the status of up to 100 selected bank lines atomically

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
$bank_statement_line_bulk_change_status_request = new \Book2000\ApiClient\Model\BankStatementLineBulkChangeStatusRequest(); // \Book2000\ApiClient\Model\BankStatementLineBulkChangeStatusRequest

try {
    $result = $apiInstance->bankStatementLineBulkChangeStatus($bank_statement_line_bulk_change_status_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BankStatementLineApi->bankStatementLineBulkChangeStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **bank_statement_line_bulk_change_status_request** | [**\Book2000\ApiClient\Model\BankStatementLineBulkChangeStatusRequest**](../Model/BankStatementLineBulkChangeStatusRequest.md)|  | |

### Return type

[**\Book2000\ApiClient\Model\BankStatementLineBulkChangeStatus200Response**](../Model/BankStatementLineBulkChangeStatus200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `bankStatementLineBulkCreateTransactions()`

```php
bankStatementLineBulkCreateTransactions($bank_statement_line_bulk_create_transactions_request): \Book2000\ApiClient\Model\BankStatementLineBulkChangeStatus200Response
```

Create a transaction for each selected bank line atomically using one template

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
$bank_statement_line_bulk_create_transactions_request = new \Book2000\ApiClient\Model\BankStatementLineBulkCreateTransactionsRequest(); // \Book2000\ApiClient\Model\BankStatementLineBulkCreateTransactionsRequest

try {
    $result = $apiInstance->bankStatementLineBulkCreateTransactions($bank_statement_line_bulk_create_transactions_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BankStatementLineApi->bankStatementLineBulkCreateTransactions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **bank_statement_line_bulk_create_transactions_request** | [**\Book2000\ApiClient\Model\BankStatementLineBulkCreateTransactionsRequest**](../Model/BankStatementLineBulkCreateTransactionsRequest.md)|  | |

### Return type

[**\Book2000\ApiClient\Model\BankStatementLineBulkChangeStatus200Response**](../Model/BankStatementLineBulkChangeStatus200Response.md)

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

Post a new transaction using the selected template and the bank line’s amount and booking date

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
bankStatementLineIndex($page, $per_page, $statement_uuid, $transaction_uuid, $status, $date_from, $date_to, $search): \Book2000\ApiClient\Model\BankStatementLineIndex200Response
```

List bank lines by booking date and ID, optionally filtered by transaction UUID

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
$page = 56; // int
$per_page = 56; // int
$statement_uuid = 'statement_uuid_example'; // string
$transaction_uuid = 'transaction_uuid_example'; // string
$status = new \Book2000\ApiClient\Model\\Book2000\ApiClient\Model\BankStatementLineStatus(); // \Book2000\ApiClient\Model\BankStatementLineStatus
$date_from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime
$date_to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime
$search = 'search_example'; // string

try {
    $result = $apiInstance->bankStatementLineIndex($page, $per_page, $statement_uuid, $transaction_uuid, $status, $date_from, $date_to, $search);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BankStatementLineApi->bankStatementLineIndex: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page** | **int**|  | [optional] |
| **per_page** | **int**|  | [optional] |
| **statement_uuid** | **string**|  | [optional] |
| **transaction_uuid** | **string**|  | [optional] |
| **status** | [**\Book2000\ApiClient\Model\BankStatementLineStatus**](../Model/.md)|  | [optional] |
| **date_from** | **\DateTime**|  | [optional] |
| **date_to** | **\DateTime**|  | [optional] |
| **search** | **string**|  | [optional] |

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

Return a bank line and its statement and transaction references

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
