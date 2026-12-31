# ERD

```mermaid
erDiagram
    categories ||--o{ products : memiliki
    locations ||--o{ products : menyimpan
    products ||--o{ stock_movements : mencatat
    users {
        int id
        string name
        string email
        string role
    }
    categories {
        int id
        string name
        text description
    }
    locations {
        int id
        string name
        text description
    }
    products {
        int id
        string code
        int category_id
        int location_id
        string size
        string color
        decimal purchase_price
        decimal selling_price
        int stock
        text description
    }
    stock_movements {
        int id
        int product_id
        string type
        int quantity
        date date
        text description
    }
```
