<?php
use Infobip\Configuration;
use Infobip\Api\SmsApi;
use Infobip\Model\SmsDestination;
use Infobip\Model\SmsTextualMessage;
use Infobip\Model\SmsAdvancedTextualRequest;

require __DIR__ . "/vendor/autoload.php";

$number = $_POST["number"];
$message = $_POST["message"];

// Ensure the number starts with '63'
if (!str_starts_with($number, '63')) {
    $number = '63' . ltrim($number, '0'); // Remove leading '0' and prepend '63'
}

$base_url = "peq463.api.infobip.com";
$api_key = "bad6881e3b4df1e45455b6a94b822f4a-2a6fa017-86f8-434d-8bdb-e754402ecd99";

$configuration = new Configuration(host: $base_url, apiKey: $api_key);

$api = new SmsApi(config: $configuration);

$destination = new SmsDestination(to: $number);

$message = new SmsTextualMessage(
    destinations: [$destination],
    text: $message, // SMS Text
    from: "Charming"
);

$request = new SmsAdvancedTextualRequest(messages: [$message]);

$response = $api->sendSmsMessage($request);

?>
