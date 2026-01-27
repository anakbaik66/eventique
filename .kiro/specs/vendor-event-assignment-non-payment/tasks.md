# Implementation Plan: Vendor Event Assignment (Non-Payment)

## Overview

This implementation plan creates a vendor assignment system with strict separation from financial operations. The approach emphasizes data isolation, clear user interface messaging, and independent budget recording workflows. All tasks focus on maintaining the non-payment architecture while providing comprehensive planning functionality.

## Tasks

- [x] 1. Set up project structure and core interfaces
  - Create directory structure for vendor assignment and budget modules
  - Define TypeScript interfaces for VendorAssignment, BudgetEntry, and service contracts
  - Set up testing framework with fast-check for property-based testing
  - _Requirements: 5.1, 5.2_

- [x] 2. Implement vendor assignment core functionality
  - [x] 2.1 Create VendorAssignmentService with CRUD operations
    - Implement assignVendorToEvent, removeVendorFromEvent, getEventVendors methods
    - Ensure no financial calculations or budget modifications
    - _Requirements: 1.1, 1.2, 1.3, 1.4_
  
  - [x] 2.2 Write property test for vendor assignment financial isolation
    - **Property 1: Vendor Assignment Financial Isolation**
    - **Validates: Requirements 1.1, 1.2, 1.4, 2.1, 2.3**
  
  - [x] 2.3 Implement VendorAssignment data model and repository
    - Create data structure with no financial fields
    - Implement persistence layer with proper data isolation
    - _Requirements: 5.1, 5.2, 7.1_
  
  - [x] 2.4 Write property test for data structure separation
    - **Property 8: Data Structure Separation**
    - **Validates: Requirements 5.1, 5.2**

- [ ] 3. Implement budget system independence
  - [ ] 3.1 Create BudgetPlanningService as separate module
    - Implement budget CRUD operations independent of vendor assignments
    - Ensure no auto-population from vendor data
    - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5_
  
  - [ ] 3.2 Write property test for budget system independence
    - **Property 2: Budget System Independence**
    - **Validates: Requirements 2.1, 7.3**
  
  - [ ] 3.3 Write property test for budget form emptiness
    - **Property 4: Budget Form Emptiness**
    - **Validates: Requirements 2.2, 3.2, 3.5**

- [ ] 4. Checkpoint - Ensure core separation works
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 5. Implement notification system
  - [ ] 5.1 Create NotificationService for budget recording prompts
    - Implement showBudgetRecordingPrompt and openEmptyBudgetForm methods
    - Use Indonesian terminology (catatan_anggaran, estimasi_biaya)
    - _Requirements: 3.1, 3.2, 3.3, 4.2_
  
  - [ ] 5.2 Write property test for notification display consistency
    - **Property 5: Notification Display Consistency**
    - **Validates: Requirements 3.1**
  
  - [ ] 5.3 Write property test for notification response handling
    - **Property 6: Notification Response Handling**
    - **Validates: Requirements 3.3**

- [ ] 6. Implement user interface components
  - [ ] 6.1 Create VendorAssignmentUI component
    - Build vendor selection and assignment interfaces
    - Include planning-only messaging and help text
    - Exclude all financial information from displays
    - _Requirements: 6.1, 6.2, 6.3, 6.5_
  
  - [ ] 6.2 Create BudgetPlanningUI component
    - Build empty budget forms with Indonesian terminology
    - Ensure complete separation from vendor assignment UI
    - _Requirements: 4.2, 6.4_
  
  - [ ] 6.3 Write property test for financial data exclusion
    - **Property 3: Financial Data Exclusion**
    - **Validates: Requirements 1.3, 6.2, 7.2, 7.4**
  
  - [ ] 6.4 Write property test for terminology compliance
    - **Property 7: Terminology Compliance**
    - **Validates: Requirements 4.1, 4.2, 4.3**

- [ ] 7. Implement error handling and validation
  - [ ] 7.1 Create error handling for vendor assignment operations
    - Define VendorAssignmentError enum and handling logic
    - Ensure errors don't trigger financial system operations
    - _Requirements: 5.5_
  
  - [ ] 7.2 Create error handling for budget operations
    - Define BudgetError enum with complete independence from vendor errors
    - Implement graceful degradation without cross-system effects
    - _Requirements: 2.4, 2.5_
  
  - [ ] 7.3 Write property test for financial system non-invocation
    - **Property 9: Financial System Non-Invocation**
    - **Validates: Requirements 5.3, 5.5**

- [ ] 8. Implement vendor assignment persistence and retrieval
  - [ ] 8.1 Create vendor assignment history and display functionality
    - Implement getEventVendors and getVendorEvents methods
    - Display only planning-relevant information
    - Maintain assignment history without financial audit trails
    - _Requirements: 7.1, 7.2, 7.4, 7.5_
  
  - [ ] 8.2 Write property test for planning-focused messaging
    - **Property 10: Planning-Focused Messaging**
    - **Validates: Requirements 6.1, 6.3, 6.5**
  
  - [ ] 8.3 Write property test for assignment persistence without financial audit
    - **Property 11: Assignment Persistence Without Financial Audit**
    - **Validates: Requirements 7.1, 7.5**

- [ ] 9. Integration and system wiring
  - [ ] 9.1 Wire vendor assignment and budget services together
    - Connect services through notification system only
    - Ensure strict boundaries and no direct dependencies
    - _Requirements: 1.5, 2.4, 2.5_
  
  - [ ] 9.2 Integrate UI components with services
    - Connect VendorAssignmentUI to VendorAssignmentService
    - Connect BudgetPlanningUI to BudgetPlanningService
    - Wire notification flows between systems
    - _Requirements: 3.1, 3.2, 3.3_
  
  - [ ] 9.3 Write integration tests for complete workflows
    - Test end-to-end vendor assignment with optional budget recording
    - Verify separation is maintained throughout all user flows
    - _Requirements: 1.1, 2.1, 3.1, 6.1_

- [ ] 10. Final checkpoint - Ensure all separation requirements work
  - Ensure all tests pass, ask the user if questions arise.

## Notes

- Each task references specific requirements for traceability
- Property tests validate universal correctness across all inputs
- Unit tests validate specific examples and error conditions
- Checkpoints ensure incremental validation of separation requirements
- All financial terminology is avoided in favor of planning-focused language