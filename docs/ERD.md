
# Entity Relationship Diagram

```mermaid
erDiagram
    USERS o|--o{ AUDIT_LOGS : generates
    VEHICLES ||--o{ PARKING_RECORDS : has
    PARKING_SLOTS ||--o{ PARKING_RECORDS : assigned_to
    PARKING_RECORDS ||--o| PAYMENTS : receives

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
        boolean is_active
    }

    VEHICLES {
        bigint id PK
        string plate_number UK
        string owner_name
        enum vehicle_type
    }

    PARKING_SLOTS {
        bigint id PK
        string slot_number UK
        enum slot_type
        enum status
    }

    PARKING_RECORDS {
        bigint id PK
        bigint vehicle_id FK
        bigint parking_slot_id FK
        datetime entry_time
        datetime exit_time
        decimal parking_fee
        enum status
    }

    PAYMENTS {
        bigint id PK
        bigint parking_record_id FK, UK
        decimal amount
        string payment_method
        datetime paid_at
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        text description
        string ip_address
    }
```
