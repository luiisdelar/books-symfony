Feature: Books API

  Scenario: Search books by query
    When I request "GET /api/books?query=quijote"
    Then the response status code should be 200
    And the JSON response should contain "data"

  Scenario: Search books with empty query
    When I request "GET /api/books?query="
    Then the response status code should be 400
    And the JSON response should contain "error"

  Scenario: Get book by id
    When I request "GET /api/books/2000"
    Then the response status code should be 200
    And the JSON response should contain "data"

  Scenario: Get missing book by id
    When I request "GET /api/books/999999999"
    Then the response status code should be 404
    And the JSON response should contain "error"