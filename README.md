# Coupon Management

## Project Overview
A simple coupon management service for an e-commerce platform that allows
creation of coupons and evaluation of the best applicable coupon for a user cart.

## Tech Stack
- PHP 8.x
- CodeIgniter 3
- JSON-based storage

## How to Run
1. Install XAMPP
2. Place project inside htdocs
3. Start Apache
4. Access APIs using Postman

## APIs
- POST /api/coupons/create
- POST /api/coupons/best

## Eligibility Support Note
This implementation supports:
- User tier based eligibility
- Cart value conditions
- Product category based eligibility

Other eligibility attributes mentioned in the assignment can be added
easily due to modular design.

