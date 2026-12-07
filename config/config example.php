<?php
// Configuración base
const BASE_URL = 'http://localhost';
const API_BASE_URL = 'http://192.168.0.101';

// Configuración de la base de datos
const DB_HOST = 'localhost';
const DB_NAME = 'sigis';
const DB_USER = 'root';
const DB_PASS = 'root';


// Configuración de Integración 
const INTEGRACIONES_SYNC_ACTIVE = true; // Interruptor general para apagar la sincro si api se cae
const INTEGRACIONES_MOODLE_ACTIVE = true;
const INTEGRACIONES_M365_ACTIVE = true;

const INTEGRACIONES_SSL_VERIFY = false;

// Configure these as environment variables in the web server to enable password recovery emails:
// SMTP_HOST, SMTP_PORT (587), SMTP_USERNAME, SMTP_PASSWORD, SMTP_FROM_EMAIL,
// SMTP_FROM_NAME (SISVENTAS), SMTP_ENCRYPTION (tls or ssl).
