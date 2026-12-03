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

  Scenario: Read the second page in product ID order
    Given the following products exist:
      | name           | price | category   |
      | Kettle         | 800   | Appliances |
      | Coffee grinder | 1200  | Appliances |
      | Toaster        | 1500  | Appliances |
    When the customer requests the product list with query "page=2&limit=1"
    Then the API response status is 200
    And the API response contains exactly 1 product
    And the API response contains the following products:
      | name           | price | category   |
      | Coffee grinder | 1200  | Appliances |

  Scenario: Read a page beyond the last product
    Given the following products exist:
      | name   | price | category   |
      | Kettle | 800   | Appliances |
    When the customer requests the product list with query "page=10000&limit=100"
    Then the API response status is 200
    And the API response contains an empty product list

  Scenario Outline: Reject invalid pagination
    When the customer requests the product list with query "<query>"
    Then the API response status is 422

    Examples:
      | query                          |
      | page=0                         |
      | page=10001                     |
      | page=9999999999999999999999999 |
      | page=1.5                       |
      | limit=0                        |
      | limit=101                      |
      | limit=abc                      |
