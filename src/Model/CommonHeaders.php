<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class CommonHeaders
{
    /**
     * @param array<string>      $to
     * @param array<string>|null $cc
     * @param array<string>|null $bcc
     * @param array<string>      $from
     * @param array<string>|null $replyTo
     */
    public function __construct(
        public ?string $messageId,
        public ?\DateTimeInterface $date,
        public array $to,
        public ?array $cc,
        public ?array $bcc,
        public array $from,
        public ?string $sender,
        public ?string $returnPath,
        public ?array $replyTo,
        public ?string $subject,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the mail.commonHeaders object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            messageId: Payload::optionalString($data, 'messageId'),
            date: Payload::lenientRfc2822DateTime($data, 'date'),
            to: Payload::optionalStringList($data, 'to') ?? [],
            cc: Payload::optionalStringList($data, 'cc'),
            bcc: Payload::optionalStringList($data, 'bcc'),
            from: Payload::optionalStringList($data, 'from') ?? [],
            sender: Payload::optionalString($data, 'sender'),
            returnPath: Payload::optionalString($data, 'returnPath'),
            replyTo: Payload::optionalStringList($data, 'replyTo'),
            subject: Payload::optionalString($data, 'subject'),
        );
    }
}
