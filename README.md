# bangpound/ses

PHP value objects for Amazon SES notification payloads: event publishing records (bounce, complaint, delivery, open, click, …) and email-receiving notifications (receipt, verdicts, receipt-rule action).

**Status: early.** The library contains only model classes. There is no parser, hydrator, or framework integration, and the per-event-type classes (`Bounce`, `Complaint`, `Delivery`, `Send`, `Reject`, `Open`, `Click`, `RenderingFailure`, `DeliveryDelay`, `Subscription`) are empty stubs.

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
└── one of: bounce, complaint, delivery, send, reject, open, click,
            failure (RenderingFailure), deliveryDelay, subscription

ReceivedEmail                  (SES email receiving)
├── notificationType: string
├── receipt: Receipt
│   ├── action: Action          (S3, SNS, Bounce, Lambda, Stop, WorkMail)
│   ├── spamVerdict / virusVerdict / spfVerdict / dkimVerdict
│   │       each a Verdict wrapping the Verdicts enum
│   │       (PASS, FAIL, GRAY, PROCESSING_FAILED)
│   └── dmarcPolicy, processingTimeMillis, recipients, timestamp
├── mail: Mail
└── content: ?string            (raw message, when the action includes it)

Mail
├── destination, messageId, source, timestamp, headersTruncated
├── headers: Header[]           (name/value pairs)
└── commonHeaders: CommonHeaders (from, to, cc, bcc, subject, …)
```

Turning SES JSON into these objects is up to you. A `@todo` on `Verdict` indicates the intended hydrator is Symfony Serializer, but this package does not depend on it.

### Example

Building a receipt verdict by hand (example only):

```php
use Bangpound\Ses\Model\SpamVerdict;
use Bangpound\Ses\Model\Verdicts;

$verdict = new SpamVerdict(Verdicts::from('PASS'));
```

## Framework integration

None. The package ships no Symfony bundle, service definitions, DI attributes, tags, or container parameters. The models are plain constructors with no dependencies to wire.

## Development

```bash
composer install     # Install dependencies / generate the autoloader
composer validate    # Check composer.json
```

Contributions follow test-driven development and go through pull requests; see `AGENTS.md`.
