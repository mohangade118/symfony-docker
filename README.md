# Symfony Docker Project

This project provides a Dockerized environment for running a Symfony application. It simplifies the setup process and ensures consistency across development environments.

## Features

- Pre-configured Docker containers for PHP, Nginx, and MySQL.
- Easy setup for Symfony applications.
- Supports local development and testing.

## Prerequisites

- Docker and Docker Compose installed on your system.

## Setup Instructions

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd symfony-docker
   ```

2. Start the Docker containers:
   ```bash
   docker-compose up -d
   ```

3. Install Symfony dependencies:
   ```bash
   docker-compose exec php composer install
   ```

4. Set up the database:
   ```bash
   docker-compose exec php bin/console doctrine:database:create
   docker-compose exec php bin/console doctrine:migrations:migrate
   ```

5. Access the application:
   - Open your browser and navigate to `http://localhost`.

## Usage

- To run Symfony commands:
  ```bash
  docker-compose exec php bin/console <command>
  ```

- To install new dependencies:
  ```bash
  docker-compose exec php composer require <package>
  ```

- To stop the containers:
  ```bash
  docker-compose down
  ```

## License

This project is licensed under the MIT License.
