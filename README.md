# bangpound/ses

PHP value objects for Amazon SES notification payloads: event publishing records (bounce, complaint, delivery, open, click, …) and email-receiving notifications (receipt, verdicts, receipt-rule action).

**Status: early.** Models plus `fromArray()` constructors that build them from decoded SES JSON. No framework integration.

## Requirements

- PHP >= 8.2

There are no runtime dependencies.

## Installation

The package is not on Packagist. Add the GitHub repository, then require it:

```bash
composer config repositories.bangpound-ses vcs https://github.com/bangpound/ses
composer require bangpound/ses:dev-main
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
├── destination, messageId, source, timestamp, headersTruncated
├── headers: Header[]           (name/value pairs)
├── commonHeaders: ?CommonHeaders (from, to, cc, bcc, subject, date?, …)
├── sourceArn, sendingAccountId, tags  (event publishing only; null otherwise)
└── sourceIp, callerIdentity          (feedback notifications only; null otherwise)
```

## Usage

SES delivers notifications through SNS; the SES JSON is the SNS message's `Message` string. Decode it and pass it to `fromArray()`:

```php
use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\Event;
use Bangpound\Ses\Model\ReceivedEmail;

$data = json_decode($snsMessage, true, flags: JSON_THROW_ON_ERROR);

try {
    if (($data['notificationType'] ?? null) === 'Received') {
        $email = ReceivedEmail::fromArray($data);   // email receiving
        $spam = $email->receipt->spamVerdict->status; // Verdicts::PASS, ...
    } else {
        $event = Event::fromArray($data);            // event publishing or feedback notification
        foreach ($event->bounce?->bouncedRecipients ?? [] as $recipient) {
            echo $recipient->emailAddress, "\n";
        }
    }
} catch (InvalidPayloadException $e) {
    // a required key is missing or has the wrong type; the message names the key
}
```

`Event::fromArray()` accepts both event-publishing records (`eventType`) and identity feedback notifications, which name the same field `notificationType`. Timestamps become `DateTimeImmutable`; optional fields absent from the payload are `null`.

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
