Feature: Loading demo products

  Scenario: Load fixtures twice without replacing existing products
    Given the following products exist:
      | name           | price | category   |
      | Coffee grinder | 990   | Clearance  |
      | Toaster        | 750   | Appliances |
    When the demo fixtures are loaded twice in append mode
    And the customer requests the product list through the API
    Then the API response status is 200
    And the product count in the response is 5
    And the API response contains the following products:
      | name           | price | category   |
      | Coffee grinder | 990   | Clearance  |
      | Toaster        | 750   | Appliances |
      | Kettle         | 800   | Appliances |
      | Coffee grinder | 1200  | Appliances |
