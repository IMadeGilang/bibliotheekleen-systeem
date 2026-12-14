# Afspraken

1. Probeer  om op tijd te komen.
2. Wekelijk pitchen.
3. Met elkaar bespreken als je iets wilt veranderen. 

# Bibliotheekleen systeem

## Ik heb gemaakt [Dustin]

- Wireframe 1 ("Alle boeken" pagina)
- Wireframe 2 (Zijbalk)


## Ik heb gemaakt [Imade]

- Database concept
- Vragenlijst (Vragen voor Sietske)

# Functionaliteiten

- Registratie pagina om accounts te maken en een login om in te loggen op dat account (must have)
- Data in de database opslaan (Accounts, boeken titels, auteurs, datum voor het lenen etc.) (must have)
- Website waar je de boeken kan selecteren en lenen met een vaste datum waar de persoon aan moet houden (must have)
- Accounts met de boeken te koppelen als ze het lenen met een datum (could have)

# User flow

- The student looking for book in the closet/table.
- The student choose one of the book.
- The student write their student_id in the system.
- The student also write the book_id and the book's title in the system.
- The student click submit to borrow the book.
- The screen show the return date.

# Planning

- 19 November: Functionaliteiten bespreken en plannen
- 30 November: Project plan presenteren, user flow maken.
- 3 December - 8 December: Samen ontwerpen en ontwikkelen
- 10 December - 12 December: Verder programmeren en de database-integratie uitvoeren
- 17 December - 19 December: Testen en problemen oplossen

# Hoe je de website open maakt

- Download Docker met deze website: "https://www.docker.com/products/docker-desktop/"
- Download de ZIP van deze repository
- Ga naar en klik op de "bibliotheekleen-systeem-main" map
- Rechterklik op de "bibliotheekleen-systeem-main" map
- Klik op "open in terminal"
- Type "docker compose up"
- Open docker
- Klik op het blauwe pijltje naar rechts naast de active container
- Klik op de blauwe link met de naam "8080:80"
- Type "/test.php" in je browser zoekbalk naast het webadres "http://localhost:8080/"

  # Database downloaden

  - Ga naar docker
  - Klik op de blauwwe link met de naam "8081:80"
  - Voer het wachtwoord "rootpassword" in
  - Klik op import
  - Klik op browse, ga naar de repository die je hebt gedownload en klik op het bestand met de naam "library_db.sql"
  - Scroll naar beneden en klik op import
