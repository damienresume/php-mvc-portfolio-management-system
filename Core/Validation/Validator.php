<?php
declare(strict_types=1);

namespace Core\Validation;

/**
 * Validator Class
 * 
 * Provides validation methods organized by functionality:
 * 
 * 1. Basic Field Validators
 * 2. Composite Entity Validators
 * 
 * Supports string validation, email validation, URL validation,
 * and composite validations for complex data structures.
 * 
 * @author Damien Lawson
 * @version 1.0.0
 */
class Validator
{
    // =====================================================
    // BASIC FIELD VALIDATORS
    // =====================================================
    /**
     * Validate a string field with length constraints
     * 
     * @param string $value The value to validate
     * @param int $min Minimum length
     * @param int $max Maximum length
     * @return array Array of validation errors (empty if valid)
     */
    public static function string($value, $min = 1, $max = 255): array
    {
        $errors = [];
        
        // Trim whitespace from the value
        $value = trim($value);
        
        if (empty($value)) {
            return ['This field is required'];
        }
        
        $length = strlen($value);
        
        if ($length < $min) {
            $errors[] = "This field must be at least {$min} characters";
        }
        
        if ($length > $max) {
            $errors[] = "This field must be less than {$max} characters";
        }
        
        return $errors;
    }
    
    /**
     * Validate an email field with basic email checking
     * 
     * @param string $value The email address to validate
     * @return array Array of validation errors (empty if valid)
     */
    public static function email($value): array
    {
        // Trim whitespace from the value
        $value = trim($value);
        
        if (empty($value)) {
            return ['Email address is required'];
        }
        
        // Basic email format validation using PHP's built-in filter
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return ['Please enter a valid email address'];
        }
        
        return [];
    }

    /**
     * Validate a URL field
     * 
     * @param string $value The URL to validate
     * @return array Array of validation errors (empty if valid)
     */
    public static function url($value): array
    {
        // Trim whitespace from the value
        $value = trim($value);
        
        if (empty($value)) {
            return ['This field is required'];
        }
        
        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            return ['Please enter a valid URL'];
        }
        
        return [];
    }
    
    // =====================================================
    // COMPOSITE ENTITY VALIDATORS
    // =====================================================
    
    /**
     * Validate project data
     * 
     * @param array $data Array containing 'title', 'description', and 'link'
     * @return array Array with 'errors' and 'data' keys
     */
    public static function validateProject(array $data): array
    {
        $errors = [];
        $sanitizedData = [];
        
        // Sanitize and validate title
        $sanitizedData['title'] = trim($data['title'] ?? '');
        $titleErrors = self::string($data['title'] ?? '', 3, 255);
        if (!empty($titleErrors)) {
            $errors['title'] = $titleErrors[0];
        }
        
        // Sanitize and validate description
        $sanitizedData['description'] = trim($data['description'] ?? '');
        $descriptionErrors = self::string($data['description'] ?? '', 10, 1000);
        if (!empty($descriptionErrors)) {
            $errors['description'] = $descriptionErrors[0];
        }
        
        // Sanitize and validate link
        $sanitizedData['link'] = trim($data['link'] ?? '');
        $linkErrors = self::url($data['link'] ?? '');
        if (!empty($linkErrors)) {
            $errors['link'] = $linkErrors[0];
        }
        
        return [
            'errors' => $errors,
            'data' => $sanitizedData
        ];
    }
}

