# Laravel Sage

[![Latest Version on Packagist](https://img.shields.io/packagist/v/fr3on/laravel-sage.svg?style=flat-square)](https://packagist.org/packages/fr3on/laravel-sage)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/fr3on/laravel-sage/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/fr3on/laravel-sage/actions/workflows/tests.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/fr3on/laravel-sage.svg?style=flat-square)](https://packagist.org/packages/fr3on/laravel-sage)
[![PHP Version Support](https://img.shields.io/badge/php-^8.3-8892bf.svg?style=flat-square)](https://www.php.net/)
[![Laravel Version Support](https://img.shields.io/badge/laravel-^11-ff2d20.svg?style=flat-square)](https://laravel.com/)
[![License](https://img.shields.io/github/license/fr3on/laravel-sage.svg?style=flat-square)](LICENSE)

A drop-in semantic cache for the Laravel AI SDK — serve cached LLM responses for meaning-similar prompts, not just exact matches.

Sage matched prompts by *meaning* using vector embeddings. "How do I reset my password?" and "I forgot my login, how to change it?" return the same cached response — instantly, at zero API cost.

## Features

- **Semantic Matching**: Matches on intent, not just string equality.
- **Zero Infra Latency**: Works with your existing Postgres (pgvector) or Redis database.
- **One-Line Integration**: Hooks natively into Laravel AI SDK agent middleware.
- **Automatic Token Savings**: Significant reduction in LLM API costs.
- **Pulse Integration**: Includes a built-in Pulse card to track hit rates and cost savings.

## Installation

You can install the package via composer:

```bash
composer require fr3on/laravel-sage
```

You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="sage-migrations"
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="sage-config"
```

## Usage

Sage hooks into the Laravel AI SDK's native agent middleware system. Add `SemanticCache` to your agent's middleware stack:

```php
use Fr3on\Sage\Middleware\SemanticCache;

class SupportAgent implements Agent, HasMiddleware
{
    public function middleware(): array
    {
        return [
            new SemanticCache(threshold: 0.92, ttl: 86400),
        ];
    }
}
```

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
