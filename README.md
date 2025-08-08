# MamboSMS PHP SDK

A lightweight PHP library for sending SMS via Bearer Token authenticated API.

---

## 📦 Installation

```bash
composer require salymmbise/mambosms

```


## 🚀 Usage

### ✅ Option 1: Pass them when you instantiate the class (RECOMMENDED)

## This is simple and flexible. You initialize the MamboSMS client like this:

```bash
use SalymMbise\MamboSMS\MamboSMS;

$sms = new MamboSMS('https://api.example.com', 'your_bearer_token');

// Then use it normally
$sms->sendSingleSMS('MYSENDERID', 'Hello!', '0713123456');

```


## 📤 Features
### 🔹 Send Single SMS
```bash
$response = $sms->sendSingleSMS('MYSENDERID', 'Hello world', '0713123456');

```

### 🔹 Send Bulk SMS
```bash
$response = $sms->sendBulkSMS('MYSENDERID', '07123456789,0712345678');
```

### 🔹 Check SMS Balance
```bash
$response = $sms->checkBalance();

```


## 🛠 Requirements
### PHP 7.4 or higher

### cURL enabled

## 📃 License
### MIT License © Salym Mbise

