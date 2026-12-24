# Book2000\ApiClient\BankStatementApi



All URIs are relative to http://book2000.ootw.development/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**bankStatementStore()**](BankStatementApi.md#bankStatementStore) | **POST** /bank-statements | Import a CAMT file and return the metadata for each statement in the file |


## `bankStatementStore()`

```php
bankStatementStore($name, $xml_file): \Book2000\ApiClient\Model\BankStatementStore200Response
```

Import a CAMT file and return the metadata for each statement in the file

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: http
$config = Book2000\ApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Book2000\ApiClient\Api\BankStatementApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$name = 'name_example'; // string
$xml_file = '/path/to/file.txt'; // \SplFileObject

try {
    $result = $apiInstance->bankStatementStore($name, $xml_file);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BankStatementApi->bankStatementStore: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**|  | |
| **xml_file** | **\SplFileObject****\SplFileObject**|  | |

### Return type

[**\Book2000\ApiClient\Model\BankStatementStore200Response**](../Model/BankStatementStore200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
