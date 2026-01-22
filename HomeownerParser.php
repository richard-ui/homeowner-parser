<?php

/**
 * Class HomeownerParser
 *
 * Parses a CSV file containing homeowner names into structured individual records.
 * Supports multiple people per row, shared last names, title normalization, initials,
 * and outputs results in array or JSON format.
 */
class HomeownerParser
{
    /** @var string Path to the CSV file to parse */
    private string $csvFile;

    // This maps different variations of titles.
    /** @var array<string, string> Map of recognized titles to normalized versions */
    private array $titleMap = [
        'Mister' => 'Mr',
        'Mr' => 'Mr',
        'Mrs' => 'Mrs',
        'Ms' => 'Ms',
        'Miss' => 'Miss',
        'Dr' => 'Dr',
        'Prof' => 'Prof'
    ];

    /** @var array<int, array<string, string|null>> Parsed people from the CSV */
    private array $people = [];

    /**
     * HomeownerParser constructor.
     *
     * @param string $csvFile Path to the CSV file to parse
     *
     * @throws InvalidArgumentException if file does not exist
     */
    public function __construct(string $csvFile)
    {
        // Ensures the CSV file exists before doing anything else.
        // Throws an exception if the file is missing.
        // Stores the file path in $this->csvFile for later parsing.
        if (!file_exists($csvFile)) {
            throw new InvalidArgumentException("CSV file not found: {$csvFile}");
        }
        $this->csvFile = $csvFile;
    }

    /**
     * Parse the CSV file and return an array of individual people.
     *
     * @return array Array of people
     */
    public function parse(): array
    {
        // Read the CSV file into an array of lines
        // Then convert each line into an array of CSV values
        $rows = array_map(
            fn($line) => str_getcsv($line, ',', '"', "\\"),
            file($this->csvFile)
        );

        // Remove the header row (column names)
        array_shift($rows);

        foreach ($rows as $row) {
            $this->parseRow($row[0]); // loops through each csv row record
        }

        return $this->people;
    }

    /**
     * Parse a single row from the CSV into one or more individual people.
     * Handles multiple names per row, shared last names, titles, first names, and initials.
     *
     * @param string $rowName The raw CSV row containing one or more names
     */
    private function parseRow(string $rowName): void
    {
        // Remove leading/trailing whitespace
        $rowName = trim($rowName);

        // Skip empty rows if any.
        if (!$rowName) return;

        $individuals = $this->splitIndividuals($rowName);

        // Break the full row into parts to determine a shared last name
        $partsAll = explode(' ', $rowName);

        $sharedLastName = array_pop($partsAll);

        foreach ($individuals as $individual) {
            // Split the individual name into parts
            $parts = explode(' ', trim($individual));

            // Skip if no parts were found
            if (!$parts) continue;

            // Extract and normalize the title
            $title = $this->extractTitle($parts);

            // Extract last name or fall back to shared last name
            $lastName = $this->extractLastName($parts, $sharedLastName);

            // Extract first name or initial
            [$firstName, $initial] = $this->extractFirstNameOrInitial($parts);

            $this->people[] = [
                'title' => $title,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'initial' => $initial
            ];
        }
    }

    /**
     * Split a CSV row into individual names by "&" or "and", trimming whitespace.
     *
     * @param string $rowName
     *
     * @return string[]
     */
    private function splitIndividuals(string $rowName): array
    {
        return array_filter(array_map('trim', preg_split('/\s*(?:&|and)\s*/i', $rowName)));
    }

    /**
     * Extract a normalized title from the start of name parts.
     *
     * @param string[] &$parts
     *
     * @return string|null
     */
    private function extractTitle(array &$parts): ?string
    {
        // Check if the first word is a recognized title
        if (isset($parts[0]) && isset($this->titleMap[$parts[0]])) {
            // Remove the title from parts and return normalized version
            return $this->titleMap[array_shift($parts)];
        }

        return null;
    }

    /**
     * Extract the last name, using shared last name if parts are empty.
     *
     * @param string[] &$parts
     * @param string|null $sharedLastName
     *
     * @return string
     */
    private function extractLastName(array &$parts, ?string $sharedLastName): string
    {
        // Remove the last element as the surname
        $lastName = array_pop($parts);

        // Use shared last name if none is present
        return $lastName ?: $sharedLastName;
    }

    /**
     * Determine first name or initial from remaining parts.
     *
     * @param string[] $parts
     *
     * @return array{0: string|null, 1: string|null} [firstName, initial]
     */
    private function extractFirstNameOrInitial(array $parts): array
    {
        if (!$parts) return [null, null];

        // Single letter (e.g. "F.") should be treated as an initial
        if (count($parts) === 1 && preg_match('/^[A-Z]\.?$/i', $parts[0])) {
            return [null, rtrim($parts[0], '.')];
        }

        return [implode(' ', $parts), null];
    }

    /**
     * Return the parsed people as a JSON string.
     *
     * @return string JSON formatted string of people
     */
    public function toJson(): string
    {
        return json_encode($this->people, JSON_PRETTY_PRINT);
    }
}
