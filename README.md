# MamboSMS PHP SDK

A lightweight PHP library for sending SMS via Bearer Token authenticated API.

---

## 🚀 Usage

### ✅ Option 1: Pass them when you instantiate the class (RECOMMENDED)

This is simple and flexible. You initialize the MamboSMS client like this:

```php
use MamboSMS\MamboSMS;

$sms = new MamboSMS('https://api.example.com', 'your_bearer_token');

// Then use it normally
$sms->sendSingleSMS('MYSENDERID', 'Hello!', '0713123456');
