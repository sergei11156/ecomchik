Feature: Getting a product through the API

  Scenario: The requested product exists
    Given a product named "Coffee grinder" with price 1200 and category "Appliances" exists
    When the customer requests that product through the API
    Then the API response status is 200
    And the API response contains the product's identifier and details

  Scenario: The requested product does not exist
    Given a product identifier that does not exist
    When the customer requests that product through the API
    Then the API response status is 404
