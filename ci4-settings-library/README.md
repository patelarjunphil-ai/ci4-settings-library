# CodeIgniter 4 Settings Library

A reusable library for managing global application settings in CodeIgniter 4.

## Installation

1. **Run the migration:**
   ```bash
   php spark migrate
   ```

## Usage

### Settings Service

The `Settings` service provides a simple way to manage your application settings.

**Getting a setting:**

```php
$siteName = service('settings')->get('site_name', 'My Default Site Name');
```

**Setting a value:**

```php
service('settings')->set('site_name', 'My Awesome Site');
```

**Getting all settings:**

```php
$allSettings = service('settings')->all();
```

### Settings Helper

A convenient `setting()` helper function is available for use in your views.

**Loading the helper:**

```php
helper('Settings');
```

**Using the helper:**

```php
<?= setting('site_name') ?>
```

## Example

### Controller

```php
<?php

namespace App\Controllers;

class SettingsController extends BaseController
{
    public function index()
    {
        helper('Settings');

        // Set a new setting
        service('settings')->set('site_name', 'My Awesome Site');

        // Get a setting
        $data['site_name'] = service('settings')->get('site_name');

        return view('settings_view', $data);
    }
}
```

### View

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings Library Demo</title>
</head>
<body>
    <h1>Settings Library Demo</h1>
    <p>The site name is: <?= setting('site_name') ?></p>
</body>
</html>
```
