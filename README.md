# Homeowner Names - Technical Test
## How to Test
1. Open your terminal and navigate to the project folder. `(home-owner-parser)`
2. Run the application using PHP: 

`php run.php`

3. The output will be printed to the terminal as JSON. For example:
e.g.


   `[
  {
    "title": "Mr",
    "first_name": "John",
    "last_name": "Smith",
    "initial": null
  },
  {
    "title": "Mrs",
    "first_name": "Jane",
    "last_name": "Smith",
    "initial": null
  },
  ...
]
`

## References
- https://www.php.net/manual/en/function.str-getcsv.php
- https://www.php.net/manual/en/function.json-encode.php
- https://www.php.net/manual/en/function.preg-split.php
- https://stackoverflow.com/questions/24829935/regular-expression-as-delimiter-in-explode
- https://stackoverflow.com/questions/9923006/how-to-split-a-string-into-array-by-regular-expression
- https://stackoverflow.com/questions/1125730/split-a-comma-delimited-string-into-an-array
