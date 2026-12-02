Feature: Deleting a product through the API

  Scenario: Delete an existing product
    Given a product named "Coffee grinder" with price 1200 and category "Appliances" exists
    When the seller deletes that product through the API
    Then the API response status is 204
    And the product no longer exists

  Scenario: Delete a product that does not exist
    Given a product identifier that does not exist
    When the seller deletes that product through the API
    Then the API response status is 404
