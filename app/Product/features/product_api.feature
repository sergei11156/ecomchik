Feature: Product API

  Scenario: Create a product
    When the seller creates a product with padded text
    Then the response is 201 with the normalized product details

  Scenario: List products
    Given the catalog is empty
    And a coffee grinder exists
    When the customer requests the product list
    Then the response is 200 with the product list

  Scenario: Get product details
    Given a coffee grinder exists
    When the customer requests its details
    Then the response is 200 with the product details

  Scenario: Update a product
    Given a coffee grinder exists
    When the seller renames it and clears its description
    Then the response is 200 with the updated product details
    And the changes are stored in the database

  Scenario: Delete a product
    Given a coffee grinder exists
    When the seller deletes it
    Then the response is 204 and the product is removed

  Scenario: Reject invalid input
    When the seller submits an invalid product
    Then the response status is 422
