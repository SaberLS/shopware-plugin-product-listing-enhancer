# ProductListingEnhancer – Instalacja

Plugin **ProductListingEnhancer** dla Shopware 6.7

## Wymagania

- [Docker i Docker Compose](https://developer.shopware.com/docs/guides/installation/setups/docker.html)
- Terminal

---

## Instalacja

### 1. Instalacja przez klonowanie repozytorium

```bash
git clone https://gitlab.com/SaberLS/productlistingenhancer.git productlistingenhancer
cd productlistingenhancer
make up
docker compose exec web composer install
make setup
make shell
bin/console plugin:install --activate ProductListingEnhancer
bin/console plugin:install --activate SwagPlatformDemoData
./bin/build-storefront.sh
bin/console cache:clear
```

### 2. Instalacja przez pobranie samego pluginu

```bash
curl -L -o ProductListingEnhancer.zip "https://gitlab.com/api/v3/projects/SaberLS%2Fproductlistingenhancer/repository/archive.zip?path=custom/plugins/ProductListingEnhancer" \
&& unzip ProductListingEnhancer.zip \
&& mkdir -p ./custom/plugins/ProductListingEnhancer \
&& mv ./*/custom/plugins/ProductListingEnhancer ./custom/plugins/ \
&& rm -rf productlistingenhancer* \
&& rm -rf ProductListingEnhancer.zip

make shell
bin/console plugin:install --activate ProductListingEnhancer
./bin/build-storefront.sh

bin/console cache:clear
```

## Możliwości rozwoju pluginu

### 1. Liczba produktów na wiersz (Products per row)

- Dodanie więcej breakpointów (np. XL >1600px, SM <576px)
- Dostosowanie liczby produktów dla niestandardowych rozdzielczości
- Możliwość definiowania osobnych ustawień dla trybu landscape / portrait na
  urządzeniach mobilnych

---

### 2. Miejsce wyświetlania dodatkowego tekstu

**Obecnie:** Pod tytułem

- Dodanie konfiguracji, która pozwoli wybrać miejsce wyświetlania z poziomu
  panelu administracyjnego
- Opcja wyświetlania tekstu w innych miejscach listingu, np. opisem produktum,
  nad ceną
- Możliwość przypisania różnych miejsc dla różnych kategorii produktów

---

### 3. Tryb wyświetlania i długość tekstu

- Dodanie konfigurowalnej liczby linii w Full Text Mode

## Najtrudniejsze elementy projektu

Napotkałem kilka wyzwań specyficznych dla Shopware:

- **Rejestracja pluginu w JavaScript** – zrozumienie, jak działa system
  PluginManager w Shopware i jak poprawnie zarejestrować własny plugin, aby
  działał w frontendzie.
- **Szukanie i modyfikacja komponentów Twig** – konieczność dokładnego
  zlokalizowania odpowiednich bloków w plikach Twig sklepu, aby wstrzyknąć
  własny kod bez nadpisywania oryginalnych szablonów.
- **Specyficzna struktura plików** – Shopware wymaga bardzo dokładnego
  rozmieszczenia plików pluginu (JS, CSS, Twig, config.xml) w określonych
  folderach, inaczej plugin nie zostanie wykryty lub nie będzie działał
  poprawnie.

## ✅ Lista zadań

### 0. Utwórz podstawowy szkielet pluginu

- [x] Skorzystaj z polecenia: `bin/console plugin:create ProductListingEnhancer`

---

### 1. Dodatkowe pole tekstowe dla produktów

- [x] Stwórz **custom field**:
  - **Set:** `product_listing_enhancer`
  - **Field:** `product_listing_enhancer_additional_text`
  - **Typ:** Long text (textarea/text editor)
  - **Label (EN):** "Additional Description Text"
- [x] Pole powinno być automatycznie tworzone podczas instalacji pluginu
- [x] Pole widoczne w panelu administracyjnym w zakładce **Specifications**
      produktu (custom fields) ![spec](./screenshots/spec.png)

---

### 2. Wyświetlanie na stronie listingu produktów

- [x] Tekst z custom field wyświetlany **pod opisem lub tytułem produktu** na
      stronie kategorii/listingu
- [x] Implementacja **dwóch trybów wyświetlania** (konfigurowalne):

#### Tryb 1: _Full Text Mode_ (domyślny)

- [x] Wyświetl tylko pierwsze 3 linie tekstu (CSS `line-clamp`)
- [x] Dodaj przycisk **Read more** (`|trans`)
- [x] Po kliknięciu: rozwiń tekst inline (bez popup)
- [x] Po rozwinięciu przycisk zmienia się na **Read less** (`|trans`)
- [x] Po kliknięciu **Read less**: zwiń z powrotem do 3 linii
      ![textmode](./screenshots/text.png)

#### Tryb 2: _Popup Mode_

- [x] Wyświetl preview tekstu (ilość znaków konfigurowalna, domyślnie 100)
- [x] Dodaj przycisk **Read more**
- [x] Po kliknięciu: otwórz **Bootstrap 5 modal** z pełnym tekstem
      ![Popup](./screenshots/popup.png)

---

### 3. Zakładka na stronie produktu

- [x] Dodaj nową zakładkę / **TAB** na stronie szczegółów produktu
- [x] Nazwa zakładki:
  - EN: "Additional Description Text" (`|trans`)
- [x] Zawartość zakładki: pełny tekst z custom field
- [x] Zakładka widoczna **tylko gdy pole zawiera treść**
      ![Tab](./screenshots/detailTab.png)

---

### 4. Konfiguracja listingu/kategorii produktów

- [x] Dodaj opcje konfiguracji w panelu pluginu:
  - **Desktop (≥1200px):** 1–6 produktów (domyślnie: 4)
  - **Tablet (768px–1199px):** 1–4 produkty (domyślnie: 3)
  - **Mobile (<768px):** 1–3 produkty (domyślnie: 2)
- [x] Użyj **Bootstrap 5 grid system** (`col-*`, `col-md-*`, `col-xl-*`)

## ![textMode](./screenshots/listing2.png)

### 5. Konfiguracja pluginu

- [x] Stwórz plik `config.xml` z następującymi opcjami:

#### Karta 1: _Text Display Settings_

- Display Mode: single-select (`full` / `popup`)
- Preview Text Length: integer (tylko dla trybu popup, domyślnie: 100)

#### Karta 2: _Products Per Row Settings_

- Products per row – Desktop: integer (1–6, domyślnie: 4)
- Products per row – Tablet: integer (1–4, domyślnie: 3)
- Products per row – Mobile: integer (1–3, domyślnie: 2)

![Konfiguracja](./screenshots/settings.png) ![Language](./screenshots/lang.png)
