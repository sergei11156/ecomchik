Feature: Listing products through the API

  Scenario: Products are available
    Given the following products exist:
      | name           | price | category   |
      | Coffee grinder | 1200  | Appliances |
      | Kettle         | 800   | Appliances |
    When the customer requests the product list through the API
    Then the API response status is 200
    And the API response contains the following products:
      | name           | price | category   |
      | Coffee grinder | 1200  | Appliances |
      | Kettle         | 800   | Appliances |

  Scenario: One product is available
    Given the following products exist:
      | name   | price | category   |
      | Kettle | 800   | Appliances |
    When the customer requests the product list through the API
    Then the API response status is 200
    And the API response contains the following products:
      | name   | price | category   |
      | Kettle | 800   | Appliances |

  Scenario: No products are available
    Given no products exist
    When the customer requests the product list through the API
    Then the API response status is 200
    And the API response contains an empty product list

