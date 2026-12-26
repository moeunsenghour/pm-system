\# Database



```mermaid

erDiagram

&#x20;   users ||--o{ project\_members : has

&#x20;   projects ||--o{ project\_members : has

&#x20;   users {

&#x20;       int id

&#x20;       string name

&#x20;       string email

&#x20;       string role

&#x20;   }

&#x20;   projects {

&#x20;       int id

&#x20;       string key

&#x20;       string name

&#x20;       string profile

&#x20;       string status

&#x20;   }

&#x20;   project\_members {

&#x20;       int project\_id

&#x20;       int user\_id

&#x20;   }

```

