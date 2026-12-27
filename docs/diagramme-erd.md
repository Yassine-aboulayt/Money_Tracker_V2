# Diagramme ERD

```mermaid
erDiagram
  USERS ||--o{ CATEGORIES : owns
  USERS ||--o{ TRANSACTIONS : records
  CATEGORIES ||--o{ TRANSACTIONS : classifies
  USERS {
    int id PK
    string full_name
    string email UK
    string password
  }
  CATEGORIES {
    int id PK
    int users_id FK
    string name
  }
  TRANSACTIONS {
    int id PK
    int users_id FK
    int category_id FK
    string type
    decimal amount
    string description
    date transaction_date
  }
```
