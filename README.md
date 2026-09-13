# KIT514 Assignment 1
## Secure Login, Authenticator App Integration, and Discord Chatbot

**Student:** Nusaiba Nizam  
**Student ID:** 203819

## Application

A Laravel web application demonstrating secure login, registration, two-factor authentication, encrypted user data, access logging, a NASA API, and a Discord Hangman chatbot.

## Main Features

### Registration
- Username, password, email, full name, phone and location.
- Username and email must be unique.
- Passwords are validated and securely hashed.
- Full name, phone and location are encrypted in the database.

### Login and Logout
- Login uses username and password.
- Invalid login details are rejected.
- The session is regenerated after login.
- Logout invalidates the session.

### Secure Home
- Only logged-in users can access the page.
- Encrypted user data is decrypted and displayed after login.
- Navigation links are shown according to the user's current access.

### Cosmic Time-Machine (API Demo)
- Uses the NASA Astronomy Picture of the Day API.
- Users select a date and receive the API result.
- Input is validated on the server.
- The page requires successful two-factor authentication.

### Access Logs
The application records page access including:
- Timestamp
- IP address
- URL
- Username
- Allowed or denied access
- HTTP method
- Route
- Status code

Logs can be viewed as:
- Table
- List
- JSON
- XML

Records can also be filtered by IP address.

### Two-Factor Authentication
- TOTP authentication using an authenticator app.
- QR code setup with a unique secret for each user.
- Six-digit code verification during setup and login.
- Recovery codes are provided.
- Recovery codes can only be used once.
- The 2FA secret is encrypted in the database.

The authenticator entry is labelled:

`KIT214-514 Secure Login Program`

### Security
- Hashed and salted passwords
- Encrypted user data
- Encrypted 2FA secret
- Server-side validation
- CSRF protection
- Secure session handling
- HTTPS
- Limited-permission MySQL user
- HTTP 403 response for restricted pages
- Extensionless URLs using `.htaccess`
- Sensitive configuration stored outside the PHP source files

### Discord Chatbot
The webhook accepts `INIT` and `MESSAGE` requests.

The chatbot implements a Hangman game with:
- Random words
- Clues
- Letter guesses
- Whole-word guesses
- Wrong guess counting
- Hints
- Reset
- Win and game-over handling

Game state is stored using the Discord `thread_id`, so the game continues across messages in the same thread.

The supplied `reply_uri` is also used to send JSON responses back to the Discord service.

## Configuration

- Laravel application served through Apache under `/a1`.
- HTTPS is configured for the application.
- `.htaccess` provides extensionless Laravel URLs.
- The Discord webhook route accepts POST requests.

Discord webhook:

`https://lab-58bf1a22-ebde-44b6-9309-7fd1dfa13e9a.australiaeast.cloudapp.azure.com:7078/a1/discord/webhook`

## Database

The application uses MySQL.

The application database user is:

`kit514_app`

The user has limited permissions on the application database and does not have administrative privileges.

## Packages

- Laravel
- Guzzle
- Google2FA
- BaconQrCode


## References

- KIT514 Assignment 1 specification and marking scheme
- Laravel: https://laravel.com/docs
- NASA APOD API: https://api.nasa.gov/
- Google2FA documentation
- BaconQrCode documentation
- Discord webhook and message documentation

## Generative AI Declaration

Generative AI was used during the development of this assignment.

Claude and ChatGPT were used to explain programming concepts, help debug problems, review code, and suggest approaches for some features.

The final application was tested and modified by me, and I am responsible for the submitted code and configuration.
