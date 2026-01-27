# Design Document: Vendor Event Assignment (Non-Payment)

## Overview

The vendor-event-assignment-non-payment feature implements a strict separation between vendor assignment for planning purposes and financial/budget management. The system treats vendor assignments as pure catalog data, ensuring no automatic financial calculations, budget reductions, or transactional implications occur when vendors are assigned to events.

The design emphasizes data isolation, clear user interface messaging, and optional budget recording workflows that maintain complete separation between planning and financial systems.

## Architecture

The system follows a layered architecture with strict boundaries between planning and financial domains:

```mermaid
graph TB
    UI[User Interface Layer]
    VendorService[Vendor Assignment Service]
    BudgetService[Budget Planning Service]
    VendorRepo[Vendor Assignment Repository]
    BudgetRepo[Budget Repository]
    
    UI --> VendorService
    UI --> BudgetService
    VendorService --> VendorRepo
    BudgetService --> BudgetRepo
    
    VendorService -.->|Optional Notification Only| UI
    
    style VendorService fill:#e1f5fe
    style BudgetService fill:#fff3e0
    style VendorRepo fill:#e1f5fe
    style BudgetRepo fill:#fff3e0
```

**Key Architectural Principles:**
- **Domain Separation**: Vendor assignment and budget systems operate independently
- **No Direct Dependencies**: Vendor service cannot directly invoke budget operations
- **Notification Pattern**: Optional budget recording uses UI notifications, not service coupling
- **Data Isolation**: Separate repositories with no cross-domain foreign keys

## Components and Interfaces

### Vendor Assignment Service

```typescript
interface VendorAssignmentService {
  assignVendorToEvent(eventId: string, vendorId: string): Promise<VendorAssignment>
  removeVendorFromEvent(eventId: string, vendorId: string): Promise<void>
  getEventVendors(eventId: string): Promise<VendorAssignment[]>
  getVendorEvents(vendorId: string): Promise<VendorAssignment[]>
}

interface VendorAssignment {
  id: string
  eventId: string
  vendorId: string
  assignedAt: Date
  assignedBy: string
  notes?: string
  // Explicitly NO financial fields
}
```

### Budget Planning Service

```typescript
interface BudgetPlanningService {
  createBudgetEntry(eventId: string, entry: BudgetEntry): Promise<BudgetEntry>
  updateBudgetEntry(entryId: string, updates: Partial<BudgetEntry>): Promise<BudgetEntry>
  getEventBudget(eventId: string): Promise<BudgetEntry[]>
  deleteBudgetEntry(entryId: string): Promise<void>
}

interface BudgetEntry {
  id: string
  eventId: string
  kategori: string
  estimasi_biaya: number
  catatan_anggaran: string
  createdAt: Date
  updatedBy: string
  // Explicitly NO vendor reference fields
}
```

### Notification Service

```typescript
interface NotificationService {
  showBudgetRecordingPrompt(eventId: string, vendorName: string): Promise<boolean>
  openEmptyBudgetForm(eventId: string): Promise<void>
}
```

### User Interface Components

```typescript
interface VendorAssignmentUI {
  displayVendorSelection(eventId: string): void
  showAssignmentConfirmation(vendorName: string): void
  displayAssignedVendors(assignments: VendorAssignment[]): void
  showPlanningOnlyMessage(): void
}

interface BudgetPlanningUI {
  openEmptyBudgetForm(eventId: string): void
  displayBudgetEntries(entries: BudgetEntry[]): void
  showBudgetRecordingPrompt(vendorName: string): Promise<boolean>
}
```

## Data Models

### Vendor Assignment Model

```typescript
interface VendorAssignment {
  id: string                    // Unique assignment identifier
  eventId: string              // Reference to event
  vendorId: string             // Reference to vendor catalog
  assignedAt: Date             // Assignment timestamp
  assignedBy: string           // User who made assignment
  notes?: string               // Optional planning notes
  status: 'assigned'           // Only status: assigned (no booking/payment statuses)
}
```

**Key Constraints:**
- No price, cost, or financial fields
- No foreign keys to budget/payment tables
- Single status value emphasizing planning nature
- Audit fields for planning history only

### Budget Entry Model

```typescript
interface BudgetEntry {
  id: string                   // Unique budget entry identifier
  eventId: string             // Reference to event
  kategori: string            // Budget category (Indonesian)
  estimasi_biaya: number      // Cost estimate (Indonesian)
  catatan_anggaran: string    // Budget notes (Indonesian)
  createdAt: Date             // Entry creation timestamp
  updatedBy: string           // User who created/updated entry
}
```

**Key Constraints:**
- No vendor reference fields
- Uses Indonesian terminology for non-financial context
- Completely independent from vendor assignment data
- Manual entry only, no auto-population

### Event Model Extensions

```typescript
interface Event {
  id: string
  name: string
  date: Date
  // ... existing event fields
  
  // Planning-related fields only
  assignedVendors?: VendorAssignment[]  // Populated via separate query
  budgetEntries?: BudgetEntry[]         // Populated via separate query
}
```

**Key Constraints:**
- Vendor assignments and budget entries loaded separately
- No calculated fields combining vendor and budget data
- Clear separation in data loading patterns

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system—essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Vendor Assignment Financial Isolation
*For any* vendor assignment operation, the system should complete the assignment without modifying any budget values, creating financial records, or triggering financial calculations.
**Validates: Requirements 1.1, 1.2, 1.4, 2.1, 2.3**

### Property 2: Budget System Independence  
*For any* budget operation, the functionality should remain identical regardless of whether vendors are assigned to the event.
**Validates: Requirements 2.1, 7.3**

### Property 3: Financial Data Exclusion
*For any* vendor assignment record or display, no financial information (prices, costs, payments) should be present in the data structure or user interface.
**Validates: Requirements 1.3, 6.2, 7.2, 7.4**

### Property 4: Budget Form Emptiness
*For any* budget form opened after vendor assignment, all fields should be empty and require manual user input.
**Validates: Requirements 2.2, 3.2, 3.5**

### Property 5: Notification Display Consistency
*For any* successful vendor assignment, the system should display the budget recording notification with consistent informational messaging.
**Validates: Requirements 3.1**

### Property 6: Notification Response Handling
*For any* user response to the budget recording notification, the system should handle "Yes", "No", and dismissal appropriately without additional unwanted actions.
**Validates: Requirements 3.3**

### Property 7: Terminology Compliance
*For any* user interface text in vendor assignment contexts, forbidden financial terms should be absent and required neutral terms should be present where appropriate.
**Validates: Requirements 4.1, 4.2, 4.3**

### Property 8: Data Structure Separation
*For any* vendor assignment data structure, there should be no foreign key relationships or direct connections to financial/budget system tables.
**Validates: Requirements 5.1, 5.2**

### Property 9: Financial System Non-Invocation
*For any* vendor assignment operation, no financial system functions or workflows should be triggered or executed.
**Validates: Requirements 5.3, 5.5**

### Property 10: Planning-Focused Messaging
*For any* vendor assignment interface or confirmation, the displayed text should emphasize planning purposes and include appropriate help messaging.
**Validates: Requirements 6.1, 6.3, 6.5**

### Property 11: Assignment Persistence Without Financial Audit
*For any* vendor assignment CRUD operation, the assignment data should persist correctly while maintaining no financial audit trail or transaction records.
**Validates: Requirements 7.1, 7.5**

## Error Handling

The system implements defensive error handling to maintain strict separation between vendor assignment and financial systems:

### Vendor Assignment Errors

```typescript
enum VendorAssignmentError {
  VENDOR_NOT_FOUND = 'VENDOR_NOT_FOUND',
  EVENT_NOT_FOUND = 'EVENT_NOT_FOUND', 
  ASSIGNMENT_ALREADY_EXISTS = 'ASSIGNMENT_ALREADY_EXISTS',
  INVALID_ASSIGNMENT_DATA = 'INVALID_ASSIGNMENT_DATA',
  ASSIGNMENT_NOT_FOUND = 'ASSIGNMENT_NOT_FOUND'
}
```

**Error Handling Principles:**
- All vendor assignment errors are isolated from financial system errors
- Error messages use planning-focused language
- No error conditions trigger financial system fallbacks
- Failed assignments do not create partial financial records

### Budget System Errors

```typescript
enum BudgetError {
  INVALID_BUDGET_DATA = 'INVALID_BUDGET_DATA',
  BUDGET_ENTRY_NOT_FOUND = 'BUDGET_ENTRY_NOT_FOUND',
  INSUFFICIENT_PERMISSIONS = 'INSUFFICIENT_PERMISSIONS'
}
```

**Error Handling Principles:**
- Budget errors are completely independent of vendor assignment errors
- Budget system failures do not affect vendor assignment operations
- No cross-system error propagation or cascading failures

### Notification System Errors

```typescript
enum NotificationError {
  NOTIFICATION_DISPLAY_FAILED = 'NOTIFICATION_DISPLAY_FAILED',
  BUDGET_FORM_OPEN_FAILED = 'BUDGET_FORM_OPEN_FAILED'
}
```

**Error Handling Principles:**
- Notification failures do not prevent vendor assignment completion
- Budget form opening failures are isolated and do not affect vendor data
- Graceful degradation maintains core vendor assignment functionality

## Testing Strategy

The testing approach combines unit tests for specific scenarios with property-based tests for comprehensive validation of the separation requirements.

### Unit Testing Focus

Unit tests validate specific examples and edge cases:

- **Vendor Assignment Scenarios**: Test assignment creation, updates, and deletion with known vendor-event pairs
- **Budget System Independence**: Verify budget operations work identically with and without vendor assignments
- **UI Component Behavior**: Test notification display, form opening, and user interaction flows
- **Error Conditions**: Validate error handling for invalid inputs, missing data, and system failures
- **Integration Points**: Test the boundaries between vendor assignment and budget systems

### Property-Based Testing Configuration

Property-based tests verify universal properties across all inputs using **fast-check** (JavaScript/TypeScript):

- **Minimum 100 iterations** per property test to ensure comprehensive input coverage
- **Random data generation** for vendors, events, budget entries, and user interactions
- **Invariant verification** that separation requirements hold across all scenarios
- **State-based testing** to verify system state remains consistent

Each property test references its corresponding design document property:
- **Feature: vendor-event-assignment-non-payment, Property 1**: Vendor Assignment Financial Isolation
- **Feature: vendor-event-assignment-non-payment, Property 2**: Budget System Independence
- And so forth for all 11 properties

### Test Data Generation Strategy

```typescript
// Example property test structure
const vendorAssignmentProperty = fc.property(
  fc.record({
    eventId: fc.uuid(),
    vendorId: fc.uuid(),
    userId: fc.uuid()
  }),
  async (testData) => {
    // Test that vendor assignment doesn't affect budget
    const initialBudget = await getBudgetTotal(testData.eventId);
    await assignVendorToEvent(testData.eventId, testData.vendorId);
    const finalBudget = await getBudgetTotal(testData.eventId);
    
    expect(finalBudget).toEqual(initialBudget);
  }
);
```

### Coverage Requirements

- **Functional Coverage**: All acceptance criteria covered by corresponding properties
- **Boundary Testing**: Edge cases for empty data, maximum values, and invalid inputs
- **Integration Coverage**: All interfaces between vendor assignment and budget systems
- **Error Path Coverage**: All error conditions and recovery scenarios
- **UI Coverage**: All user interface components and interaction flows

The dual testing approach ensures both concrete correctness (unit tests) and universal correctness (property tests) while maintaining strict validation of the separation requirements.