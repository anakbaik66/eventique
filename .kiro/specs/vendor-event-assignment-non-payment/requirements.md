# Requirements Document

## Introduction

The vendor-event-assignment-non-payment feature enables users to assign vendors to events for planning purposes only, with strict separation from any financial calculations or budget management. This feature ensures that vendor assignment remains purely informational and does not trigger automatic budget reductions or financial transactions.

## Glossary

- **System**: The Eventique event planning platform
- **User**: Event organizer using the platform
- **Vendor**: Service provider that can be assigned to events for planning
- **Event**: Planned occasion requiring vendor services
- **Budget_Planner**: Manual budget recording system separate from vendor assignment
- **Vendor_Assignment**: The act of linking a vendor to an event for planning purposes
- **Catatan_Anggaran**: Budget notes/records (Indonesian term for budget recording)
- **Estimasi_Biaya**: Cost estimation (Indonesian term for cost estimates)

## Requirements

### Requirement 1: Vendor Assignment Without Financial Impact

**User Story:** As an event organizer, I want to assign vendors to my events for planning purposes, so that I can keep track of potential service providers without affecting my budget calculations.

#### Acceptance Criteria

1. WHEN a user assigns a vendor to an event, THE System SHALL record the assignment without performing any financial calculations
2. WHEN a vendor is assigned to an event, THE System SHALL NOT automatically reduce the event budget
3. WHEN a vendor is assigned to an event, THE System SHALL NOT store or calculate vendor pricing information
4. WHEN a vendor is assigned to an event, THE System SHALL NOT create any financial transaction records
5. THE System SHALL treat vendor assignments as planning data only, separate from financial systems

### Requirement 2: Budget System Separation

**User Story:** As an event organizer, I want my budget management to remain completely separate from vendor assignments, so that I maintain full control over financial planning.

#### Acceptance Criteria

1. THE Budget_Planner SHALL operate independently of vendor assignment actions
2. WHEN a vendor is assigned to an event, THE Budget_Planner SHALL NOT auto-populate with vendor cost information
3. WHEN a vendor is assigned to an event, THE System SHALL NOT automatically create budget entries
4. THE System SHALL NOT assume any financial relationship between assigned vendors and budget records
5. THE System SHALL maintain complete separation between vendor catalog data and financial calculations

### Requirement 3: Optional Budget Recording Notification

**User Story:** As an event organizer, I want to be optionally prompted to record budget information after assigning a vendor, so that I can choose when to manually enter financial estimates.

#### Acceptance Criteria

1. WHEN a vendor is successfully assigned to an event, THE System SHALL display an informational notification asking if the user wants to record budget estimates
2. WHEN the user selects "Yes" to budget recording, THE System SHALL open an empty Budget_Planner form with no pre-filled data
3. WHEN the user selects "No" or dismisses the notification, THE System SHALL complete the vendor assignment without further action
4. THE notification SHALL be purely informational and SHALL NOT imply any financial obligation or booking status
5. THE Budget_Planner form SHALL remain completely empty when opened, requiring manual user input

### Requirement 4: Non-Financial Terminology

**User Story:** As a platform user, I want the system to use appropriate non-financial terminology, so that there is no confusion about the non-transactional nature of vendor assignments.

#### Acceptance Criteria

1. THE System SHALL NOT use terms like "payment", "price_vendor", "order", "invoice", or "paid" in vendor assignment contexts
2. THE System SHALL use neutral terms like "catatan_anggaran", "estimasi_biaya", and "keterangan" for budget-related functions
3. THE System SHALL NOT display vendor status indicators like "booked", "confirmed", or "paid"
4. THE System SHALL use planning-focused language that emphasizes the informational nature of vendor assignments
5. THE System SHALL clearly distinguish between vendor assignment (planning) and budget recording (financial estimation)

### Requirement 5: Data Isolation

**User Story:** As a system administrator, I want vendor assignment data to be completely isolated from financial systems, so that the platform maintains its non-payment architecture.

#### Acceptance Criteria

1. THE System SHALL store vendor assignments in data structures separate from financial/budget systems
2. THE System SHALL NOT create foreign key relationships between vendor assignments and payment/transaction tables
3. WHEN vendor assignment data is processed, THE System SHALL NOT trigger any financial calculation workflows
4. THE System SHALL maintain vendor assignments as pure catalog/reference data
5. THE System SHALL ensure that vendor assignment operations cannot accidentally invoke financial system functions

### Requirement 6: User Interface Clarity

**User Story:** As an event organizer, I want the user interface to clearly communicate that vendor assignment is for planning only, so that I understand no financial commitment is being made.

#### Acceptance Criteria

1. WHEN displaying vendor assignment interfaces, THE System SHALL include clear messaging about the planning-only nature
2. THE System SHALL NOT display any pricing, cost, or financial information during vendor assignment
3. WHEN a vendor is assigned, THE System SHALL confirm the action with language emphasizing planning/reference purposes
4. THE System SHALL provide clear visual separation between vendor assignment and budget management interfaces
5. THE System SHALL include help text or tooltips explaining that vendor assignment does not create financial obligations

### Requirement 7: Assignment Persistence and Retrieval

**User Story:** As an event organizer, I want to view and manage my vendor assignments for planning purposes, so that I can track which vendors I'm considering for each event.

#### Acceptance Criteria

1. THE System SHALL persist vendor assignments as planning reference data
2. WHEN a user views an event, THE System SHALL display assigned vendors without any financial information
3. THE System SHALL allow users to add, remove, and modify vendor assignments without financial implications
4. WHEN displaying vendor assignments, THE System SHALL show only planning-relevant information (vendor name, contact, services)
5. THE System SHALL maintain assignment history for planning reference without creating financial audit trails