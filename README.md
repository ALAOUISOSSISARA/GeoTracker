# GeoTracker

A mobile geolocation system that captures GPS coordinates from an Android device and stores them in a remote MySQL database through a PHP backend.

---

## Table of Contents

- [Overview](#overview)
- [System Architecture](#system-architecture)
- [Technologies Used](#technologies-used)
- [Project Structure](#project-structure)
- [Database Setup](#database-setup)
- [Backend Setup](#backend-setup)
- [Android Setup](#android-setup)
- [Demo](#demo)
- [Author](#author)

---

## Overview

GeoTracker is a client-server application that demonstrates how a mobile Android app can communicate with a PHP/MySQL backend over a local network. The application captures the device's GPS position, displays it in real time, and transmits it to the server, which stores it persistently in a relational database.

---

## System Architecture

```
Android App (GeoTracker)
        |
        | HTTP POST (Volley)
        |
        v
PHP Backend (save_location.php)
        |
        | PDO
        |
        v
MySQL Database (geoloc_db > geo_position)
```



The general workflow is as follows:

1. The Android device obtains a new GPS position.
2. The application formats the data and prepares an HTTP POST request.
3. The PHP entry point receives the parameters.
4. A GeoPoint object is instantiated with the received data.
5. The GeoPointService inserts the record into the database.
6. The server returns a JSON response indicating success or failure.

---

## Technologies Used

| Layer | Technology |
|---|---|
| Mobile | Android (Java), API 21+ |
| HTTP Client | Volley 1.2.1 |
| Backend | PHP 8, PDO |
| Database | MySQL 8, utf8mb4 |
| Local Server | XAMPP (Apache + MySQL) |
| IDE | Android Studio |

---

## Project Structure

```
GeoTracker/
|
├── android/                        # Android Studio project
│   ├── app/
│   │   ├── manifests/
│   │   │   └── AndroidManifest.xml
│   │   ├── java/com/geotracker/app/
│   │   │   └── MainActivity.java
│   │   └── res/
│   │       └── layout/
│   │           └── activity_main.xml
│   └── build.gradle.kts
|
└── server/                         # PHP backend
    ├── classe/
    │   └── GeoPoint.php            # Business model class
    ├── connexion/
    │   └── DatabaseManager.php     # PDO connection manager
    ├── dao/
    │   └── DataRepository.php      # Data access interface
    ├── service/
    │   └── GeoPointService.php     # Data access implementation
    └── save_location.php           # HTTP entry point
```

---

## Database Setup

Open phpMyAdmin and execute the following SQL script:

```sql
CREATE DATABASE IF NOT EXISTS geoloc_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE geoloc_db;

CREATE TABLE geo_position (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    latitude    DOUBLE       NOT NULL,
    longitude   DOUBLE       NOT NULL,
    captured_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    device_id   VARCHAR(64)  NOT NULL,
    precision_m FLOAT        NULL COMMENT 'GPS accuracy in meters'
);
```

<img width="1334" height="594" alt="image" src="https://github.com/user-attachments/assets/42a48241-edff-4a40-a390-d5bdda65f2ad" />

### Table description

| Column | Type | Description |
|---|---|---|
| id | INT | Auto-incremented primary key |
| latitude | DOUBLE | North-south coordinate |
| longitude | DOUBLE | East-west coordinate |
| captured_at | DATETIME | Timestamp of the GPS capture |
| device_id | VARCHAR(64) | Unique identifier of the Android device |
| precision_m | FLOAT | GPS accuracy in meters (optional) |

---

## Backend Setup

### Requirements

- XAMPP or any Apache + PHP + MySQL stack
- PHP 8.0 or higher
- MySQL 8.0 or higher

### Installation

1. Clone or copy the `server/` folder into your `htdocs` directory and rename it `geoloc`.

```
xampp/htdocs/geoloc/
```

2. Start Apache and MySQL from the XAMPP control panel.

3. Verify the server is running by sending a POST request to:

```
POST http://localhost/geoloc/save_location.php
```

With the following form-data parameters:

| Key | Example Value |
|---|---|
| latitude | 31.6295 |
| longitude | -7.9811 |
| device_id | test_device_001 |
| precision_m | 5.0 |

Expected response:

```json
{
    "status": "success",
    "message": "Position enregistree avec succes.",
    "data": {
        "latitude": 31.6295,
        "longitude": -7.9811,
        "captured_at": "2026-05-07 23:14:48",
        "device_id": "test_device_001"
    }
}
```
<img width="937" height="900" alt="WhatsApp Image 2026-05-07 at 23 03 57 (1)" src="https://github.com/user-attachments/assets/c785a07d-97e7-494c-a1b6-b199a7b1e3d9" />

---

## Android Setup

### Requirements

- Android Studio (latest stable)
- Android SDK API 21 or higher
- Emulator or physical device on the same network as the server

### Installation

1. Open the `android/` folder in Android Studio.

2. In `MainActivity.java`, update the server URL constant:

```java
// For emulator (points to host machine localhost)
private static final String SERVER_URL =
        "http://10.0.2.2/geoloc/save_location.php";

// For physical device (replace with your machine's local IP)
private static final String SERVER_URL =
        "http://192.168.X.X/geoloc/save_location.php";
```

3. Sync Gradle dependencies and run the application.

4. Accept the location permissions when prompted.

5. Enable GPS on the device or simulate a position via the emulator's Extended Controls.

### Android Permissions

| Permission | Purpose |
|---|---|
| ACCESS_FINE_LOCATION | Access precise GPS coordinates |
| ACCESS_COARSE_LOCATION | Access approximate network-based location |
| INTERNET | Send data to the PHP server |
| READ_PHONE_STATE | Read device identifier |

---

## Demo

> A demonstration video is available below showing the full application workflow, from GPS capture to database insertion.

[tp11dev.webm](https://github.com/user-attachments/assets/b1c85751-5c33-4916-962b-3da3ec163900)


---

## Author

Developed by **Sara Alaouisossi**  
Academic project — Mobile Development  
2025 / 2026
