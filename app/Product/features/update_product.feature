Feature: Updating a product through the API

  Scenario: Normalize product text on update
    Given a product named "Coffee grinder" with price 1200 and category "Appliances" exists
    When the seller updates the product with padded text
    Then the API response status is 200
    And the response contains normalized product text

  Scenario: Update a product's name and price
    Given a product named "Coffee grinder" with price 1200 and category "Appliances" exists
    When the seller updates the product name to "Electric grinder" and price to 1500 through the API
    Then the API response status is 200
    And the product has name "Electric grinder", price 1500 and category "Appliances"

  Scenario: Reject a negative price
    Given a product named "Coffee grinder" with price 1200 and category "Appliances" exists
    When the seller updates the product price to -1 through the API
    Then the API response status is 422
    And the product has name "Coffee grinder", price 1200 and category "Appliances"

  Scenario: Update a product that does not exist
    Given a product identifier that does not exist
    When the seller updates the product price to 1000 through the API
    Then the API response status is 404

  Scenario: Keep the product's current name
    Given a product named "Coffee grinder" with price 1200 and category "Appliances" exists
    When the seller updates the product name to "Coffee grinder" and price to 1500 through the API
    Then the API response status is 200
    And the product has name "Coffee grinder", price 1500 and category "Appliances"

  Scenario: Reject a name used by another product
    Given a product named "Kettle" exists
    And a product named "Coffee grinder" with price 1200 and category "Appliances" exists
    When the seller updates the product name to "  Kettle  " and price to 1500 through the API
    Then the API response status is 409
    And the product has name "Coffee grinder", price 1200 and category "Appliances"

  Scenario: Clear optional product details
    Given a product with a description and weight exists
    When the seller clears the product description and weight through the API
    Then the API response status is 200
    And the product description and weight are not specified

  Scenario: Reject a negative weight
    Given a product named "Coffee grinder" with price 1200 and category "Appliances" exists
    When the seller updates the product weight to -1 through the API
    Then the API response status is 422
    And the product has name "Coffee grinder", price 1200 and category "Appliances"

  Scenario: Reject clearing a required field
    Given a product named "Coffee grinder" with price 1200 and category "Appliances" exists
    When the seller clears the product name through the API
    Then the API response status is 422
    And the product has name "Coffee grinder", price 1200 and category "Appliances"

  Scenario Outline: Reject an invalid product name
    Given a product named "Coffee grinder" with price 1200 and category "Appliances" exists
    When the seller updates a product with a name of <length> copies of "<character>"
    Then the API response status is 422

    Examples:
      | length | character |
      | 0      | x         |
      | 3      | SPACE     |
      | 256    | x         |
