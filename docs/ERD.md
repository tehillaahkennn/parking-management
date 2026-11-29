# Entity Relationship Diagram (ERD)

## Parking Management System

```mermaid
erDiagram
    USERS o|--o{ AUDIT_LOGS : generates
    VEHICLES ||--o{ PARKING_RECORDS : has
    PARKING_SLOTS ||--o{ PARKING_RECORDS : assigned_to
    PARKING_RECORDS ||--o| PAYMENTS : has

    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string remember_token
        string role
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    VEHICLES {
        bigint id PK
        string plate_number UK
        string owner_name
        enum vehicle_type
        timestamp created_at
        timestamp updated_at
    }

    PARKING_SLOTS {
        bigint id PK
        string slot_number UK
        enum slot_type
        enum status
        timestamp created_at
        timestamp updated_at
    }

    PARKING_RECORDS {
        bigint id PK
        bigint vehicle_id FK
        bigint parking_slot_id FK
        datetime entry_time
        datetime exit_time
        decimal parking_fee
        enum status
        timestamp created_at
        timestamp updated_at
    }

    PAYMENTS {
        bigint id PK
        bigint parking_record_id FK, UK
        decimal amount
        string payment_method
        datetime paid_at
        timestamp created_at
        timestamp updated_at
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        text description
        string ip_address
        timestamp created_at
        timestamp updated_at
    }
```

## Relationship Notes

- One vehicle can have multiple parking records over time.
- One parking slot can be referenced by multiple parking records over time.
- Each parking record can have zero or one payment.
- A user can generate multiple audit logs; audit logs may have no associated user.
- Email, plate number, and slot number are unique.
- `payments.parking_record_id` is a unique foreign key.
- Deleting referenced vehicles or parking slots is restricted.
- Deleting a user sets the related audit log user ID to null.
