# farazsms/symfony-bundle

**Faraz SMS (فراز اس ام اس)**

- https://farazsms.com
- https://docs.farazsms.com

Symfony bundle that autowires the [`farazsms/php`](https://farazsms.com) client into your
application, configured from environment variables. Supports Symfony 6.1+, 7 & 8 · PHP 8.1+.

> Composer resolves against the PHP you run: Symfony 6.1–6.4 needs PHP 8.1+, Symfony 7 needs 8.2+, Symfony 8 needs 8.4+.
> Symfony 6.0 is not supported — this bundle builds on `AbstractBundle`, added in 6.1.

## Installation

```bash
composer require farazsms/symfony-bundle
```

With Symfony Flex the bundle is registered automatically. Otherwise add it to
`config/bundles.php`:

```php
return [
    // ...
    FarazSMS\SymfonyBundle\FarazSMSBundle::class => ['all' => true],
];
```

## Configuration

Create `config/packages/farazsms.yaml`:

```yaml
farazsms:
    api_key: '%env(FARAZSMS_API_KEY)%'
    # base_url defaults to https://api.iranpayamak.com
    # base_url: '%env(FARAZSMS_BASE_URL)%'
```

Set the API key in your `.env`:

```dotenv
FARAZSMS_API_KEY=your-api-key-here
```

API reference: [https://docs.farazsms.com](https://docs.farazsms.com)

## Usage

The `FarazSMS\FarazSMS` client is registered as a service and can be autowired
directly into your own services and controllers:

```php
use FarazSMS\FarazSMS;

final class NotificationService
{
    public function __construct(private FarazSMS $sms) {}

    public function notify(): void
    {
        $this->sms->sendPattern('your-pattern-code', '0912xxxxxxx', [
            'name' => 'Ali',
        ]);

        // or a simple message:
        // $this->sms->sendSimple('Hello', ['0912xxxxxxx'], '90008361');

        // check balance:
        // $balance = $this->sms->balance();
    }
}
```

## License

Released under the [MIT License](LICENSE). Copyright (c) 2026 FarazSMS.
