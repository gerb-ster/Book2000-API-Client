# Book2000\ApiClient\InvoiceApi



All URIs are relative to http://book2000.ootw.development/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**invoiceShow()**](InvoiceApi.md#invoiceShow) | **GET** /invoices/{invoice} | Return the invoice and its attachments with base64-encoded file contents |


## `invoiceShow()`

```php
invoiceShow($invoice): \Book2000\ApiClient\Model\InvoiceShow200Response
```

Return the invoice and its attachments with base64-encoded file contents

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: http
$config = Book2000\ApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Book2000\ApiClient\Api\InvoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$invoice = 'invoice_example'; // string | The invoice UUID

try {
    $result = $apiInstance->invoiceShow($invoice);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoiceApi->invoiceShow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **invoice** | **string**| The invoice UUID | |

### Return type

[**\Book2000\ApiClient\Model\InvoiceShow200Response**](../Model/InvoiceShow200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
