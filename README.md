# KIT514 Assignment 1
## Secure Login, Authenticator App Integration, and Discord Chatbot

**Student:** Nusaiba Nizam  
**Student ID:** 203819

## Application

This assignment is a secure Laravel web application with login, registration, two-factor authentication, encrypted user data, access logging, a public web API, HTTPS, and a Discord Hangman chatbot.

The Discord webhook uses POST requests.

## Features Implemented

### Registration

- New users can create an account.
- A unique username is required.
- Passwords are validated on the server.
- Passwords are securely hashed.
- Email, full name, phone and location are collected.
- Full name, phone and location are encrypted before being stored in the database.

### Login and Logout

- Users log in using their username and password.
- Invalid login details are rejected.
- The session is regenerated after login.
- Users can log out and the session is invalidated.

### Secure Home Page

The secure home page is only available to logged-in users.

It displays the user's stored information after it has been decrypted.

The navigation menu changes depending on the current page and the user's access. The Cosmic Time-Machine link is only displayed when two-factor authentication has been passed for the current session.

### NASA Cosmic Time-Machine

The NASA APOD API is used for this page.

Users can enter a date and request the NASA Astronomy Picture of the Day for that date.

The server validates the date before sending the request and displays the returned image, title, date and explanation.

The page requires two-factor authentication.

### Access Logging

Page requests are stored in the database.

The log records include:

- Timestamp
- IP address
- Requested URL
- Username
- Allowed or denied access
- HTTP method
- Route
- Status code
- Event and reason information

The access log can be viewed as:

- HTML table
- List view
- JSON
- XML

Records can also be filtered by IP address.

### Two-Factor Authentication

The application uses time-based one-time passwords (TOTP).

Users can:

- Set up an authenticator app.
- Scan a QR code.
- Enter a six-digit authentication code.
- Use two-factor authentication when logging in.
- Use recovery codes if they lose access to their authenticator app.

The 2FA secret is encrypted in the database.

Recovery codes are generated securely and stored in a protected form. Each recovery code can only be used once.

The authenticator entry is labelled:

`KIT514-514 Secure Login Program`

### Security Features

The application includes several security measures:

- Password hashing and salting
- Encrypted user data
- Encrypted two-factor authentication secret
- Environment variables for sensitive configuration
- Sensitive private keys stored outside the web root
- Secure session handling
- Session regeneration after login
- Session invalidation on logout
- Secure and HTTPOnly cookies
- HTTPS
- Server-side input validation
- CSRF protection
- A MySQL application user with limited permissions
- 403 response for users who do not have permission
- Extensionless URLs using `.htaccess`

The MySQL application user only has the permissions required by the application.

### Discord Chatbot

The Discord webhook accepts both `INIT` and `MESSAGE` requests.

The chatbot implements a Hangman game.

The game includes:

- Random words
- Clues
- Letter guesses
- Whole-word guesses
- Wrong guess counting
- Hints
- Resetting the game
- Win and game-over handling

The game state is stored using the Discord `thread_id`, so the same game continues across multiple messages in the same thread.

The chatbot also reads the provided `reply_uri` and sends a JSON message to it.

## Database

The application uses MySQL.

The application database user is:

`kit514_app`

The user has limited permissions on the application database and does not have unnecessary administrative permissions.

## Packages Used

The project uses Composer packages for parts of the application, including:

- Laravel framework
- Guzzle HTTP client
- Google2FA package for TOTP
- BaconQrCode for QR code generation

## Two-Factor Authentication Screenshot

A screenshot of the authenticator app entry is included with this assignment.

The entry is labelled:

`KIT514-514 Secure Login Program`

## Testing

The application was tested for:

- Registration
- Username uniqueness
- Password validation
- Login and logout
- Two-factor authentication setup
- Six-digit TOTP verification
- Recovery code login
- Secure page access
- NASA API requests
- Access log views
- IP filtering
- HTTP 403 responses
- HTTPS access
- Extensionless URLs
- Discord `INIT`
- Discord `MESSAGE`
- Hangman game logic
- Persistent game state across messages

## References

The main references used for this assignment were:

- KIT514 Assignment 1 specification and marking scheme
- Laravel documentation: https://laravel.com/docs
- NASA Astronomy Picture of the Day API: https://api.nasa.gov/
- Google2FA package documentation
- BaconQrCode package documentation
- Discord webhook and message documentation

## Generative AI Declaration

Generative AI was used during the development of this assignment.

ChatGPT was used to help explain programming concepts, debug problems, review parts of the implementation, and suggest approaches for some features. The application was tested and modified on my VM during development.

I am responsible for the final code, configuration, testing and submitted work.

No GitHub Copilot was used in this assignment.
