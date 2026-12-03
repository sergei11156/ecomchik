Feature: Creating a product

  Scenario: Normalize product text on creation
    When the seller creates a product with padded text
    Then the API response status is 201
    And the response contains normalized product text

  Scenario: Create a product with required fields
    Given no product named "Coffee grinder BDD" exists
    When the seller creates a product named "Coffee grinder BDD" with price 1200 and category "Appliances"
    Then the product is created and the response contains its details
    And the product description and weight are not specified

  Scenario: The product name is already taken
    Given a product named "Coffee grinder BDD" exists
    When the seller creates a product named "Coffee grinder BDD" with price 1200 and category "Appliances"
    Then creation is rejected with status 409 and a duplicate name message

  Scenario: A product has a negative price
    When the seller creates a product named "Coffee grinder BDD" with price -1 and category "Appliances"
    Then creation is rejected with status 422

  Scenario: Create a product without a category
    When the seller creates a product named "Uncategorized" with price 100 and no category
    Then the product is created without a category

  Scenario Outline: Reject invalid prices
    When the seller creates a product with price <price>
    Then creation is rejected with a client error

    Examples:
      | price      |
      | -1         |
      | 2147483648 |
      | 1.5        |
      | "100"      |

  Scenario: Accept the largest price supported by the database
    When the seller creates a product with price 2147483647
    Then the product is created with price 2147483647

  Scenario Outline: Reject an invalid product name
    When the seller creates a product with a name of <length> copies of "<character>"
    Then creation is rejected with status 422

    Examples:
      | length | character |
      | 0      | x         |
      | 3      | SPACE     |
      | 256    | x         |
