Feature: Addressing a product by its identifier

  Scenario Outline: Reject a malformed product identifier
    When the customer sends a "<method>" request for a malformed product identifier
    Then the API response status is 404

    Examples:
      | method |
      | GET    |
      | PATCH  |
      | DELETE |

  Scenario: Validate the patch body before parsing the identifier
    When the seller sends an invalid patch for a malformed product identifier
    Then the API response status is 422
