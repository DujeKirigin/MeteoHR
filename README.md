# MeteoHR — PHP Weather REST API

A university backend project built with PHP, MySQL, and a custom MVC architecture.

MeteoHR retrieves weather data from Croatian Meteorological and Hydrological Service (DHMZ) XML sources, stores the data in a MySQL database, and exposes it through REST-style JSON endpoints.

## Features

- Retrieve and store air temperatures for selected Croatian cities
- Retrieve and store sea temperatures
- Retrieve regional weather warnings
- Manage monitored cities using CRUD operations
- Configure sea stations and warning regions through database records
- Access historical and latest stored weather data through JSON endpoints

## Technologies

- PHP
- MySQL
- MVC architecture
- REST-style API
- JSON and XML
- XAMPP / Apache

## Architecture

The project separates responsibilities into:

- **Model:** Database access and data operations
- **View:** API documentation and homepage
- **Control:** Request processing and endpoint logic
- **Util:** Request handling and XML data retrieval
- **AppCore:** Application routing

Routes are defined in `system/routes.inc.php`.

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/index.php/gradovi` | List monitored cities |
| GET | `/index.php/gradovi/{id}` | Retrieve a city |
| POST | `/index.php/gradovi` | Create a city |
| PUT | `/index.php/gradovi/{id}` | Update a city |
| DELETE | `/index.php/gradovi/{id}` | Delete a city |
| GET | `/index.php/temperature-zraka` | Historical air temperatures |
| GET | `/index.php/trenutne-temperature` | Latest stored air temperatures |
| GET | `/index.php/temperature-mora` | Sea temperatures |
| GET | `/index.php/upozorenja` | Weather warnings |
| GET | `/index.php/dohvati-podatke` | Retrieve and store weather data |

POST, PUT, and DELETE operations require a configured authorization token.

**Note:** The data retrieval endpoint modifies the database despite using GET. This is a limitation of the educational implementation.

## Getting Started

1. Install XAMPP with PHP, Apache, and MySQL.
2. Clone this repository into `C:\xampp\htdocs\MeteoHR`.
3. Start Apache and MySQL.
4. Import `meteohr.sql` into MySQL using phpMyAdmin.
5. Copy `system/config.inc.example.php` to `system/config.inc.php`.
6. Copy `system/options.inc.example.php` to `system/options.inc.php`.
7. Update the local database settings and replace the example authorization token with your own private token.
8. Open `http://localhost/MeteoHR/`.

The local configuration files are excluded from Git.

## Screenshots

### API Documentation
![API Documentation](docs/screenshots/home.PNG)

### Air Temperatures
![Air Temperatures](docs/screenshots/temperatures.PNG)

### Sea Temperatures
![Sea Temperatures](docs/screenshots/sea-temperatures.PNG)

### Weather Warning — Historical Example
![Historical Weather Warning](docs/screenshots/warning.PNG)

The weather warning screenshot shows historical sample data,
not a current weather warning.

## Testing

The application was manually tested on December 8, 2026 using XAMPP.

Verified functionality:

- Connecting to MySQL
- Retrieving monitored cities
- Returning stored air and sea temperatures
- Returning stored weather warnings
- Fetching new weather data from external XML sources
- Saving newly retrieved temperatures in MySQL
- Returning JSON responses

The successful retrieval operation stored five air temperature records and five sea temperature records.

The project also includes basic PHP test scripts in the `tests/` directory. Comprehensive automated testing has not been verified.

## Limitations

- Intended for local development and educational use.
- Token-based authorization is basic and not suitable as a complete production authentication system.
- External XML data availability depends on the source providers.
- The weather retrieval endpoint is not idempotent and uses GET to perform writes.
- Stored records are not automatically guaranteed to represent current weather conditions.

## About

This project was developed as part of university coursework to practice backend programming, MVC architecture, relational databases, REST APIs, and integration with external XML data sources.

It is an educational project, not a production weather service.