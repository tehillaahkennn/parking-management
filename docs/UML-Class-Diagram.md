
# UML Class Diagram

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
        +__construct(hourlyRate: int = 15)
        +calculate(minutes: int) int
    }

    class ParkingRecordController {
        -feeCalculator: ParkingFeeStrategy
        +__construct(feeCalculator: ParkingFeeStrategy)
        +store()
        +checkout()
    }

    class AppServiceProvider {
        +register()
        +boot()
    }

    ParkingFeeStrategy <|.. AbstractParkingFeeStrategy
    AbstractParkingFeeStrategy <|-- ParkingFeeCalculator
    AbstractParkingFeeStrategy <|-- DiscountedParkingFeeCalculator

    ParkingRecordController ..> ParkingFeeStrategy : depends on
    AppServiceProvider ..> ParkingFeeStrategy : binds
    AppServiceProvider ..> ParkingFeeCalculator : registers
```
