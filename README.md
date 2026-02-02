# Mini Ticketing System (Helpdesk) - Laravel

A simple helpdesk system where users can create support tickets and admins can respond and manage ticket status.

## Features
- Authentication using Laravel Breeze
- Roles: user, admin
- Users:
  - Create tickets (subject, description, optional category)
  - View own tickets
- Admins:
  - View all tickets
  - Filter tickets by status (open/pending/closed)
  - Respond to tickets (comment-like system)
  - Change ticket status
- Eloquent Relationships:
  - User hasMany Tickets
  - Ticket hasMany Responses
- Validation using Form Requests
- API:
  - GET /api/tickets?status=open&user_id=3
  - Protected using Laravel Sanctum token auth

## Tech Stack
- Laravel
- Breeze (Auth scaffolding)
- Tailwind CSS
- Sanctum (API tokens)

---

## Local Setup Instructions

### 1) Clone repository
```bash
git clone https://github.com/YOUR_USERNAME/helpdesk-ticketing-system.git
cd helpdesk-ticketing-system
