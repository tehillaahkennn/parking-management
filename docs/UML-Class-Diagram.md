# UML Class Diagram — Parking Management System

## Parking Fee Strategy

```mermaid
classDiagram
    direction TB

    class ParkingFeeStrategy {
        <<interface>>
        +calculate(minutes: int) int
    }

    class AbstractParkingFeeStrategy {
        <<abstract>>
        -hourlyRate: int
        +__construct(hourlyRate: int)
        #calculateHourlyFee(minutes: int) int
    }

    class ParkingFeeCalculator {
        +__construct()
        +calculate(minutes: int) int
    }

    class DiscountedParkingFeeCalculator {
        +__construct(hourlyRate: int)
        +calculate(minutes: int) int
    }

    ParkingFeeStrategy <|.. AbstractParkingFeeStrategy
    AbstractParkingFeeStrategy <|-- ParkingFeeCalculator
    AbstractParkingFeeStrategy <|-- DiscountedParkingFeeCalculator
```

## OOP Principles Demonstrated

- **Abstraction:** `ParkingFeeStrategy` defines the fee calculation contract.
- **Inheritance:** `ParkingFeeCalculator` and `DiscountedParkingFeeCalculator` extend `AbstractParkingFeeStrategy`.
- **Encapsulation:** `hourlyRate` is private in the abstract strategy.
- **Polymorphism:** Different fee calculators implement `calculate()` using their respective fee rules.

## Implementation Files

- `app/Contracts/ParkingFeeStrategy.php`
- `app/Services/Fees/AbstractParkingFeeStrategy.php`
- `app/Services/ParkingFeeCalculator.php`
- `app/Services/Fees/DiscountedParkingFeeCalculator.php`
