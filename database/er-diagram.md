```mermaid
erDiagram
    USERS ||--o{ CHARACTERS : manages
    SPECIES ||--o{ CHARACTERS : classifies
    CHARACTER_STATUSES ||--o{ CHARACTERS : defines

    STORY_CATEGORIES ||--o{ STORY_THREADS : contains
    STORY_THREADS ||--o{ STORY_REPLIES : receives
    CHARACTERS ||--o{ STORY_REPLIES : writes

    CHARACTERS ||--o{ SOCIAL_POSTS : publishes
    CHARACTERS ||--o| SOCIAL_PROFILES : owns
    CHARACTERS ||--o{ CHARACTER_STORIES : creates
    CHARACTERS ||--o{ STORY_HIGHLIGHTS : creates

    STORY_HIGHLIGHTS ||--o{ HIGHLIGHT_ITEMS : contains
    CHARACTER_STORIES ||--o{ HIGHLIGHT_ITEMS : appears_in

    CHARACTERS ||--o{ SIGNATURE_ELEMENTS : uses
    STORY_THREADS ||--o{ SIGNATURE_ELEMENTS : displays

    USERS {
        int felhasznaloID PK
        varchar Felhasznalonev
    }

    CHARACTERS {
        int multiID PK
        int userID
        int fajID
        int multiStatuszID
        varchar multiNev
        varchar multiKep
    }

    SPECIES {
        int fajID PK
        text fajNev
        text fajSzin
        text fajLeiras
    }

    CHARACTER_STATUSES {
        int statuszID PK
        varchar statuszKod
        varchar statuszNev
    }

    STORY_CATEGORIES {
        int temaID PK
        varchar temaNev
        varchar temaKep
    }

    STORY_THREADS {
        int szalID PK
        varchar szalNev
        int temaID
    }

    STORY_REPLIES {
        int hszID PK
        int szalID
        int multiID
        text hszSzoveg
        datetime hszDatum
    }

    SOCIAL_POSTS {
        int instagramPosztID PK
        int multiID
        text kepURL
        text leiras
        datetime datum
    }

    SOCIAL_PROFILES {
        int instagramProfilID PK
        int multiID UK
        varchar instagramNev
        text bio
    }

    CHARACTER_STORIES {
        int instagramSztoriID PK
        int multiID
        text kepURL
        datetime lejart
    }

    STORY_HIGHLIGHTS {
        int instagramSztoriAlbumID PK
        int multiID
        varchar nev
        text boritoURL
    }

    HIGHLIGHT_ITEMS {
        int instagramSztoriAlbumID PK
        int instagramSztoriID PK
        int sorrend
    }

    SIGNATURE_ELEMENTS {
        int signoID PK
        int multiID
        int szalID
        text signoTop
        text signoBottom
    }

    USER_STYLESHEETS {
        int cssID PK
        varchar cssTipus
    }

    LOCATIONS {
        int locationID PK
        varchar locationName
        text locationDesc
    }

    TOOLS {
        int toolID PK
        varchar toolName
        text toolDesc
    }
```