# ipt2-library-decena
# IPT 2 Week 2 Take-Home Lab: Library Catalog in JSON

**Name:** Decena, Christian Luke Ferrer
**Section:** _[3A]_
**Course:** Integrative Programming and Technologies 2 · St. Louis College of Bulanao

## Files

| File | What it does |
|------|--------------|
| `fixed.json` | The corrected JSON from Part 1 |
| `books.json` | Catalog data, 8 books (Part 2) |
| `catalog.php` | HTML table of the books (Part 3) |
| `books-api.php` | The catalog as JSON, with filters (Part 4) |
| `books-db.php` | The MySQL `books` table as JSON (Part 5) |
| `books.sql` | Export of the `books` table |
| `README.md` | This file |

## Part 1: Error Table

| Line | Error | Fix |
|------|-------|-----|
| 3 | Key uses single quotes | `"location"` |
| 9 | `True` is not a valid boolean (JSON is case-sensitive) | `true` |
| 10 | Number has a leading zero (`03`) | `3` |
| 11 | Trailing comma inside the array (`"Classic",]`) | `["Novel", "Classic"]` |
| 11 | Trailing comma after the last property of the object | Remove the comma after `]` |
| 14 | Key is not in quotes (`isbn`) | `"isbn"` |
| 16 | Comments (`// sequel of Noli`) are not allowed in JSON | Delete the comment |
| 18 | Missing comma after `"copies": 2` | `"copies": 2,` |

## Screenshots

### jsonlint result (`fixed.json` and `books.json`)
![jsonlint fixed.json](c:\Users\admin\Downloads\Screenshot_8-12-2026_1154_localhost.jpeg)
![jsonlint books.json](c:\Users\admin\Downloads\Screenshot_8-12-2026_11453_localhost.jpeg)

### catalog.php working
![catalog working](c:\Users\admin\Downloads\Screenshot_8-12-2026_111932_localhost.jpeg)

### catalog.php error message (one comma deleted from books.json)
![catalog error](c:\Users\admin\Downloads\Screenshot_8-12-2026_112643_localhost.jpeg)

### Postman: books-api.php
1. `books-api.php`
   ![all books](c:\Users\admin\Downloads\all books.png)
2. `books-api.php?genre=Poetry`
   ![genre poetry](c:\Users\admin\OneDrive\Pictures\Screenshots\genre poetry.png)
3. `books-api.php?available=true`
   ![available true](c:\Users\admin\OneDrive\Pictures\Screenshots\avail books.png)
4. `books-api.php?genre=Classic&available=true`
   ![classic available](c:\Users\admin\Downloads\classic available.png)

### Postman: books-db.php
Working:
![db working](c:\Users\admin\OneDrive\Pictures\Screenshots\db.php.png)

MySQL stopped (500 response):
![db 500](c:\Users\admin\OneDrive\Pictures\Screenshots\Screenshot 2026-12-08 115740.png)

## Reflection Questions

**1. Why does `books-api.php` send a `Content-Type: application/json` header, but `catalog.php` does not?**
`books-api.php` returns raw data meant for other programs, so the header tells the client (like Postman or JavaScript) to read the response as JSON instead of text or HTML. `catalog.php` outputs an HTML page meant for people to view in a browser, and PHP already sends `text/html` by default, so no extra header is needed.

**2. In Part 5, why did you have to convert `"1"` to `true` and `"Poetry,Classic"` to an array before sending the JSON?**
MySQL rows are flat and mysqli returns every value as a string, so without converting, the API would send `"1"` and one long genre string. Converting them makes `books-db.php` return the same data types and shape as `books.json` and `books-api.php`, so any program reading it can use `available` as a real boolean and loop through `genres` as an array without extra work.

**3. What would happen to another program reading your API if you forgot `array_values()` after filtering?**
`array_filter()` keeps the original keys, so the filtered array could have keys like `0, 2, 5`, and `json_encode` would turn `books` into an object with numbered keys instead of an array. A program expecting an array would then break, for example JavaScript's `books.length` would be undefined and `books.forEach()` or `books.map()` would throw an error.
