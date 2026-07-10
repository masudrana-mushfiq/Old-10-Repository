# Ticket Booking Mobile App

#### Make Your Travel Journey Excellent with Bus – Fast, Easy & Reliable
**Platforms:** Android  
**Framework:** React Native with Expo   
**Backend / Database:** Firebase (Authentication, Cloud Firestore)  

---

## Project Overview

**Ticket Booking** is a modern **Bus Ticket Booking Mobile Application** built for local and intercity travel in Bangladesh.

The application is specially designed as a **local area bus travel solution** with a simple and easy-to-use interface so that even slightly literate users can book bus tickets without difficulty.

The app digitalizes the traditional bus ticket system and removes the need for long counter queues.

**Users can:**

* Search available buses
* Check real-time seat availability
* Select seats visually
* Book tickets securely
* Receive QR-based digital tickets
* View booking history
* Submit complaints

---

### App Preview
- [Download This App Now ](https://drive.google.com/file/d/1vSY5sKqjyvcT17sFOS3A3Gp1Oq12Drba/view?usp=drive_link)
<table>
  <tr>
    <td><img src="https://github.com/user-attachments/assets/bd1ce7ae-0e83-49ea-87be-3d33f8b0c195" width="200"/></td>
    <td><img src="https://github.com/user-attachments/assets/65565a39-09a8-4163-b668-ae9d4d25f11e" width="200"/></td>
    <td><img src="https://github.com/user-attachments/assets/45f411d0-6128-49da-995a-ff561ab789eb" width="200"/></td>
    <td><img src="https://github.com/user-attachments/assets/554c1e8c-a2d7-4b58-b756-184fbbedb8c6" width="200"/></td>
  </tr>
   <tr>
    <td><img src="https://github.com/user-attachments/assets/5abbd2c1-c9f9-4772-8761-f3447075eac0" width="200"/></td>
    <td><img src="https://github.com/user-attachments/assets/64989546-5c34-42bb-a2cf-81a4b01557b0" width="200"/></td>
    <td><img src="https://github.com/user-attachments/assets/2a9580d9-489c-41a1-8e1c-f3fdca77ba6a" width="200"/></td>
    <td><img src="https://github.com/user-attachments/assets/ba3d1c9e-bff6-4ea1-8e0b-4fbfce1908f9" width="200"/></td>
  </tr>
</table> 

---

## Problem Statement

In many areas of Bangladesh:

* Bus tickets are sold manually
* Passengers stand in long queues
* Seat availability is unclear
* Pricing lacks transparency
* Rural passengers have limited access to digital services

Ticket Booking solves these problems by offering a simple and reliable digital platform focused only on **bus travel booking**.

---

## Our Solution

**Ticket Booking provides:**

* Real-time seat management system
* Secure login and authentication
* Digital QR ticket generation
* Payment verification system
* Complaint & notification system
* Admin management panel

**The system is optimized for:**

* Local bus routes
* District-level travel
* Step-by-step booking flow
* Easy navigation for rural users

---

## Tech Stack

* **React Native 0.81.5**
* **Expo SDK 54**
* **Expo Router (File-based navigation)**
* **TypeScript**
* **Firebase v12**

  * Firebase Authentication
  * Cloud Firestore

---

## Key Features

### 1. User Authentication

* Email & password login
* Secure Firebase authentication
* Persistent login session using `AsyncStorage`  

### 2. Bus Search

* Select departure location
* Select destination
* Select travel date
* View available buses

### 3. Seat Selection

* Visual seat layout
* Color-coded seat availability
* Automatic total price calculation

### 4. Ticket Booking

* Secure booking confirmation
* Transaction ID storage
* Payment verification

### 5. QR Code Ticket

* Digital QR ticket generation
* Easy ticket verification

### 6. Profile Management

* View booking history
* Manage personal details
* Logout option

### 7. Complaint System

* Submit service complaints
* Track complaint status
* Receive admin response notifications

### 8. Admin Panel

The Admin Panel provides full system control and monitoring capabilities.

**Admins can:**
* Add, update, and manage bus schedules
* Monitor real-time seat availability
* View and manage all user bookings
* Verify payments and confirm transactions
* Handle user complaints and provide responses
* Manage notifications sent to users
* Monitor overall system activity and data

---

## App Flow

1. User opens the app
2. User logs in or registers
3. Selects departure, destination, and date
4. Available buses are displayed
5. User selects preferred bus
6. Seat layout appears with availability
7. User selects seats
8. Seats are temporarily locked (10-minute freeze system)
9. User completes payment
10. Booking is confirmed and QR ticket is generated
11. Booking history is updated in profile

---

## Seat Locking & Concurrency Solution

### Problem Faced

A major technical challenge was:

> Multiple users attempting to select the same seat at the same time.

Without control, duplicate bookings could occur.

---

### Solution Implemented

#### 1. 10-Minute Temporary Seat Freeze

* When a user selects a seat, it is frozen for **10 minutes**
* Other users cannot select that seat during this period
* If payment is not completed within 10 minutes, the seat becomes available again

---

#### 2. Firestore Seat Management

In the `buses` collection:

* `bookedSeats` → permanently booked seats
* `lockedSeats` → temporarily frozen seats

When a seat is selected:

* It is added to the `lockedSeats` array
* A timestamp is stored
* A checker verifies expiration time
* Expired locked seats are automatically released

This ensures real-time seat protection and prevents double booking.

---

## Firebase Database Structure

### 1. admins

| Field | Type   |
| ----- | ------ |
| uid   | string |
| role  | string |

---

### 2. users

| Field      | Type      |
| ---------- | --------- |
| uid        | string    |
| fullName   | string    |
| email      | string    |
| phone      | string    |
| gender     | string    |
| bookingIds | array     |
| createdAt  | timestamp |

---

### 3. buses

| Field         | Type      |
| ------------- | --------- |
| busId         | string    |
| busName       | string    |
| from          | string    |
| to            | string    |
| date          | timestamp |
| departureTime | string    |
| price         | number    |
| totalSeats    | number    |
| bookedSeats   | array     |
| lockedSeats   | array     |
| acType        | string    |

---

### 4. bookings

| Field           | Type      |
| --------------- | --------- |
| bookingId       | string    |
| userId          | string    |
| busId           | string    |
| passengerName   | string    |
| seatLabels      | array     |
| totalPrice      | number    |
| paymentMethod   | string    |
| paymentVerified | boolean   |
| transactionId   | string    |
| createdAt       | timestamp |

---

### 5. complaints

| Field       | Type      |
| ----------- | --------- |
| title       | string    |
| description | string    |
| name        | string    |
| email       | string    |
| phone       | string    |
| type        | string    |
| status      | string    |
| userId      | string    |
| createdAt   | timestamp |

---

### 6. notifications

| Field     | Type      |
| --------- | --------- |
| title     | string    |
| message   | string    |
| userId    | string    |
| userEmail | string    |
| status    | boolean   |
| createdAt | timestamp |

---

## Installation & Setup

### Prerequisites

* Node.js (LTS recommended)
* Expo CLI
* Android Studio (for Android testing) or Expo Go Mobile App

---

### Clone Repository

```bash
git clone https://github.com/MasudRanaMushfiq/Ticket-Booking-App.git
cd Ticket-Booking-App
```

### Install Dependencies

```bash
npm install
```

### Start Development Server

```bash
npm start
```

### Run on Android

```bash
npm run android
```

---

## Future Improvements

* Live GPS bus tracking
* Full online payment gateway integration
* Loyalty rewards system
* Web version
* Transport company dashboard

---

## Project Goal

To make **local bus travel in Bangladesh** more efficient, transparent, and accessible by providing a reliable and easy-to-use digital bus ticket booking solution.

---

## License

This project is private.
For collaboration or usage permission,  please contact with me.

**Developed by Masud Rana Mushfiq**

---
