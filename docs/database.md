# Database

```mermaid
erDiagram
    users ||--o{ project_members : has
    projects ||--o{ project_members : has
    users {
        int id
        string name
        string email
        string role
    }
    projects {
        int id
        string key
        string name
        string profile
        string status
    }
    project_members {
        int project_id
        int user_id
    }
```
