# PocketSession

A simple session management library for Pocket PHP boilerplate

## Installation

```bash
composer require pocketphp/pocket-session
```

```
use PocketSession\UserSession;

UserSession::set('user_id', 1);
echo UserSession::get('user_id');

```