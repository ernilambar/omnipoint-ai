# Omnipoint AI Provider for OpenAI Compatible

WordPress plugin that registers any OpenAI-compatible API endpoint as an AI provider for the WordPress AI Client.

[![Latest release](https://img.shields.io/github/v/release/ernilambar/omnipoint-ai?label=release&color=blue)](https://github.com/ernilambar/omnipoint-ai/releases/latest)
[![CI status](https://img.shields.io/github/actions/workflow/status/ernilambar/omnipoint-ai/php-lint.yml?branch=main&label=CI)](https://github.com/ernilambar/omnipoint-ai/actions/workflows/php-lint.yml)
[![Minimum WordPress version](https://img.shields.io/badge/WordPress-7.0%2B-blue?logo=wordpress)](#requirements)
[![Required PHP version](https://img.shields.io/badge/PHP-7.4%2B-blue?logo=php)](#requirements)
[![License](https://img.shields.io/github/license/ernilambar/omnipoint-ai?label=license&color=blue)](LICENSE)

## Requirements

- WordPress 7.0+
- PHP 7.4+
- An OpenAI-compatible API endpoint (API key required unless the provider is local)

## Installation

1. Install and activate the plugin.
2. Go to **Settings → Omnipoint AI** and set the API Endpoint URL.
3. Set the API key under **Settings → Connectors**.
4. Configure the AI Client under **Settings → AI**.

## Configuration

By default the plugin connects to `https://api.openai.com/v1`. Override it via the settings screen, or via environment variables:

```
OMNIPOINT_AI_BASE_URL=https://your-endpoint.example.com/v1
OMNIPOINT_AI_API_KEY=your-api-key
```

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for development setup, coding standards, and pull request guidelines.

## License

[GPLv2 or later](LICENSE) © [Nilambar Sharma](https://www.nilambar.net)
