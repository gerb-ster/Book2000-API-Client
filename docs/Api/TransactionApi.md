# Book2000\ApiClient\TransactionApi



All URIs are relative to http://book2000.ootw.development/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**transactionIndex()**](TransactionApi.md#transactionIndex) | **GET** /transactions | List transactions with filters and pagination |
| [**transactionRegister()**](TransactionApi.md#transactionRegister) | **POST** /transactions/register | Register a transaction, its balanced journal entries and an optional invoice |
| [**transactionShow()**](TransactionApi.md#transactionShow) | **GET** /transactions/{transaction} | Return a transaction with its journal entries and source reference |


## `transactionIndex()`

```php
transactionIndex($page, $per_page, $search, $date_from, $date_to, $ledger_codes, $sort_by): \Book2000\ApiClient\Model\TransactionIndex200Response
```

List transactions with filters and pagination

Apply sortBy rules in their supplied order, using the same key and order pairs as the web table. The default order is newest booking date first.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: http
$config = Book2000\ApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Book2000\ApiClient\Api\TransactionApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$page = 56; // int
$per_page = 56; // int
$search = 'search_example'; // string
$date_from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime
$date_to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime
$ledger_codes = array('ledger_codes_example'); // string[]
$sort_by = array(new \Book2000\ApiClient\Model\\Book2000\ApiClient\Model\TransactionIndexSortByParameterInner()); // \Book2000\ApiClient\Model\TransactionIndexSortByParameterInner[]

try {
    $result = $apiInstance->transactionIndex($page, $per_page, $search, $date_from, $date_to, $ledger_codes, $sort_by);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TransactionApi->transactionIndex: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page** | **int**|  | [optional] |
| **per_page** | **int**|  | [optional] |
| **search** | **string**|  | [optional] |
| **date_from** | **\DateTime**|  | [optional] |
| **date_to** | **\DateTime**|  | [optional] |
| **ledger_codes** | [**string[]**](../Model/string.md)|  | [optional] |
| **sort_by** | [**\Book2000\ApiClient\Model\TransactionIndexSortByParameterInner[]**](../Model/\Book2000\ApiClient\Model\TransactionIndexSortByParameterInner.md)|  | [optional] |

### Return type

[**\Book2000\ApiClient\Model\TransactionIndex200Response**](../Model/TransactionIndex200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `transactionRegister()`

```php
transactionRegister($transaction_register_request): \Book2000\ApiClient\Model\TransactionRegister200Response
```

Register a transaction, its balanced journal entries and an optional invoice

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: http
$config = Book2000\ApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Book2000\ApiClient\Api\TransactionApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$transaction_register_request = new \Book2000\ApiClient\Model\TransactionRegisterRequest(); // \Book2000\ApiClient\Model\TransactionRegisterRequest

try {
    $result = $apiInstance->transactionRegister($transaction_register_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TransactionApi->transactionRegister: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **transaction_register_request** | [**\Book2000\ApiClient\Model\TransactionRegisterRequest**](../Model/TransactionRegisterRequest.md)|  | |

### Return type

[**\Book2000\ApiClient\Model\TransactionRegister200Response**](../Model/TransactionRegister200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `transactionShow()`

```php
transactionShow($transaction): \Book2000\ApiClient\Model\TransactionShow200Response
```

Return a transaction with its journal entries and source reference

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: http
$config = Book2000\ApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Book2000\ApiClient\Api\TransactionApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$transaction = 'transaction_example'; // string | The transaction UUID

try {
    $result = $apiInstance->transactionShow($transaction);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TransactionApi->transactionShow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **transaction** | **string**| The transaction UUID | |

### Return type

[**\Book2000\ApiClient\Model\TransactionShow200Response**](../Model/TransactionShow200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
