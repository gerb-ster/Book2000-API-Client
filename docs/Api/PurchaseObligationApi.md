# Book2000\ApiClient\PurchaseObligationApi



All URIs are relative to http://book2000.ootw.development/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**purchaseObligationPay()**](PurchaseObligationApi.md#purchaseObligationPay) | **POST** /purchase-obligations/{obligation}/payments | Post a full or partial payment and reduce the outstanding amount |
| [**purchaseObligationShow()**](PurchaseObligationApi.md#purchaseObligationShow) | **GET** /purchase-obligations/{obligation} | Return the original and remaining amount of an obligation |
| [**purchaseObligationStore()**](PurchaseObligationApi.md#purchaseObligationStore) | **POST** /purchase-obligations | Book the purchase on account and record the outstanding amount |


## `purchaseObligationPay()`

```php
purchaseObligationPay($obligation, $purchase_obligation_pay_request): \Book2000\ApiClient\Model\PurchaseObligationStore200Response
```

Post a full or partial payment and reduce the outstanding amount

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: http
$config = Book2000\ApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Book2000\ApiClient\Api\PurchaseObligationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$obligation = 56; // int
$purchase_obligation_pay_request = new \Book2000\ApiClient\Model\PurchaseObligationPayRequest(); // \Book2000\ApiClient\Model\PurchaseObligationPayRequest

try {
    $result = $apiInstance->purchaseObligationPay($obligation, $purchase_obligation_pay_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PurchaseObligationApi->purchaseObligationPay: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **obligation** | **int**|  | |
| **purchase_obligation_pay_request** | [**\Book2000\ApiClient\Model\PurchaseObligationPayRequest**](../Model/PurchaseObligationPayRequest.md)|  | |

### Return type

[**\Book2000\ApiClient\Model\PurchaseObligationStore200Response**](../Model/PurchaseObligationStore200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `purchaseObligationShow()`

```php
purchaseObligationShow($obligation): \Book2000\ApiClient\Model\PurchaseObligationShow200Response
```

Return the original and remaining amount of an obligation

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: http
$config = Book2000\ApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Book2000\ApiClient\Api\PurchaseObligationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$obligation = 56; // int

try {
    $result = $apiInstance->purchaseObligationShow($obligation);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PurchaseObligationApi->purchaseObligationShow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **obligation** | **int**|  | |

### Return type

[**\Book2000\ApiClient\Model\PurchaseObligationShow200Response**](../Model/PurchaseObligationShow200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `purchaseObligationStore()`

```php
purchaseObligationStore($purchase_obligation_store_request): \Book2000\ApiClient\Model\PurchaseObligationStore200Response
```

Book the purchase on account and record the outstanding amount

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: http
$config = Book2000\ApiClient\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Book2000\ApiClient\Api\PurchaseObligationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$purchase_obligation_store_request = new \Book2000\ApiClient\Model\PurchaseObligationStoreRequest(); // \Book2000\ApiClient\Model\PurchaseObligationStoreRequest

try {
    $result = $apiInstance->purchaseObligationStore($purchase_obligation_store_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PurchaseObligationApi->purchaseObligationStore: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **purchase_obligation_store_request** | [**\Book2000\ApiClient\Model\PurchaseObligationStoreRequest**](../Model/PurchaseObligationStoreRequest.md)|  | |

### Return type

[**\Book2000\ApiClient\Model\PurchaseObligationStore200Response**](../Model/PurchaseObligationStore200Response.md)

### Authorization

[http](../../README.md#http)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
