# bangpound/ses

PHP value objects for Amazon SES notification payloads: event publishing records (bounce, complaint, delivery, open, click, …) and email-receiving notifications (receipt, verdicts, receipt-rule action).

**Status: early.** Models plus `fromArray()` constructors that build them from decoded SES JSON. No framework integration.

## Requirements

- PHP >= 8.2

There are no runtime dependencies.

## Installation

```bash
composer require bangpound/ses
```

## How the models fit together

All classes live in `Bangpound\Ses\Model`. Constructor parameters mirror the JSON field names SES sends.

```
Event                          (SES event publishing)
├── eventType: string
├── mail: Mail
└── one of:
    ├── bounce: Bounce                 (bounceType, bounceSubType, bouncedRecipients: BouncedRecipient[], …)
    ├── complaint: Complaint           (complainedRecipients: ComplainedRecipient[], feedbackId, …)
    ├── delivery: Delivery             (processingTimeMillis, recipients, smtpResponse, remoteMtaIp, …)
    ├── send: Send                     (always empty, per SES)
    ├── reject: Reject                 (reason)
    ├── open: Open                     (ipAddress, userAgent, isBotEvent, …)
    ├── click: Click                   (link, linkTags, ipAddress, userAgent, isBotEvent, …)
    ├── failure: RenderingFailure      (templateName, errorMessage)
    ├── deliveryDelay: DeliveryDelay   (delayType, delayedRecipients: DelayedRecipient[], expirationTime, …)
    └── subscription: Subscription     (contactList, new/oldTopicPreferences: TopicPreferences, …)

ReceivedEmail                  (SES email receiving)
├── notificationType: string
├── receipt: Receipt
│   ├── action: Action          (S3, SNS, Bounce, Lambda, Stop, WorkMail)
│   ├── spamVerdict / virusVerdict / spfVerdict / dkimVerdict / dmarcVerdict
│   │       each a Verdict wrapping the Verdicts enum
│   │       (PASS, FAIL, GRAY, PROCESSING_FAILED)
│   └── dmarcPolicy, processingTimeMillis, recipients, timestamp
├── mail: Mail
└── content: ?string            (raw message, when the action includes it)

Mail
├── destination, messageId, source, timestamp, ?headersTruncated
├── headers: Header[]           (name/value pairs)
├── commonHeaders: ?CommonHeaders (from, to, cc, bcc, subject, date?, …)
├── sendingAccountId, sourceArn   (event publishing and feedback notifications; null on received mail;
│                                  sourceArn is also absent from the open and click examples)
├── tags                          (event publishing only; null on notifications and received mail)
└── sourceIp, callerIdentity      (feedback notifications only; null otherwise)
```

## Usage

SES delivers notifications through SNS. The SES JSON is the `Message` string of the SNS envelope (or the whole request/queue body when SNS raw message delivery is enabled). This library starts after that: pass the decoded `Message` to `fromArray()`.

```php
use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\Event;
use Bangpound\Ses\Model\ReceivedEmail;

// $message: the SNS envelope's "Message" string (after you verified the envelope, see Security)
try {
    $data = json_decode($message, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($data)) {
        throw new InvalidPayloadException('Expected a JSON object.');
    }

    $type = $data['notificationType'] ?? $data['eventType'] ?? null;
    if ('AmazonSnsSubscriptionSucceeded' === $type) {
        return; // SES test message sent when a topic is subscribed; it has no "mail" key
    }

    if ('Received' === $type) {
        $email = ReceivedEmail::fromArray($data);     // email receiving
        $spam = $email->receipt->spamVerdict->status; // Verdicts::PASS, ...
    } else {
        $event = Event::fromArray($data);             // event publishing or feedback notification
        foreach ($event->bounce?->bouncedRecipients ?? [] as $recipient) {
            echo $recipient->emailAddress, "\n";
        }
    }
} catch (\JsonException | InvalidPayloadException $e) {
    // not JSON, or a required key is missing or has the wrong type; for the latter the message names the key
}
```

`Event::fromArray()` accepts both event-publishing records (`eventType`) and identity feedback notifications, which name the same field `notificationType`. It requires a `mail` key, so SES's `AmazonSnsSubscriptionSucceeded` test notification is rejected with `InvalidPayloadException`; check the type first as above. For the known types (`Bounce`, `Complaint`, `Delivery`, `Send`, `Reject`, `Open`, `Click`, `Rendering Failure`, `DeliveryDelay`, `Subscription`) the matching object must be present, and a `notificationType` of `Received` is rejected (use `ReceivedEmail::fromArray()`); unknown types are accepted. `ReceivedEmail::fromArray()` requires `notificationType` to be `Received`. Parse failures throw `InvalidPayloadException`, whose public `path` property is the dotted path of the offending key from the payload root, with list indexes in brackets (for example `bounce.bouncedRecipients[1].emailAddress`, `receipt.spamVerdict.status`, or `mail.tags.campaign` for a message tag); the message is prefixed with the path of the enclosing object (`bounce.bouncedRecipients[1]: Missing required key "emailAddress".`). Each enclosing level wraps the inner exception, so `getPrevious()` leads back to the leaf error. Timestamps are `DateTimeImmutable` (the properties are typed `DateTimeImmutable`); optional fields absent from the payload are `null`.

## Security

This library only maps an already-decoded SES payload to objects. It does not:

- verify SNS message signatures or check the `TopicArn`;
- handle `SubscriptionConfirmation` or `UnsubscribeConfirmation` messages;
- unwrap the SNS envelope or an SQS message body.

Verify the SNS signature (for example with `aws/aws-php-sns-message-validator`) and check that the message comes from your topic before trusting any content. Every string field (subjects, addresses, headers, diagnostic codes, raw `content`) can be influenced by an attacker, especially on received mail and bounces: escape them before rendering or logging.

## Framework integration

None. The package ships no Symfony bundle, service definitions, DI attributes, tags, or container parameters. The models are plain constructors with no dependencies to wire.

## Development

```bash
composer install                              # Install dependencies
vendor/bin/phpunit                            # Run the test suite
vendor/bin/phpunit --filter <testMethodName>  # Run one test
vendor/bin/phpstan analyse                    # Static analysis (level 8, baseline in phpstan-baseline.neon)
vendor/bin/php-cs-fixer fix                   # Apply code style (@Symfony); run under PHP 8.2–8.5
composer validate --strict --no-check-lock    # Validate composer.json
```

CI runs the tests on PHP 8.2–8.6 with lowest and highest dependencies, plus the linters above and `composer audit`. Coverage is reported in the job summary and as a pull request comment.

Contributions follow test-driven development and go through pull requests; see `AGENTS.md`.
