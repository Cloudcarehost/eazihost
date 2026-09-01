/* =========================================================
CLOUDCAREHOST - DATABASE REDESIGN
Phase 1
========================================================= */
/* =========================================================
1. DROP OLD TABLES
========================================================= */
/* Disable FK checks so old relationships do not block drops */
SET
    FOREIGN_KEY_CHECKS = 0;

/* Old product/pricing tables */
DROP TABLE IF EXISTS plan_features;

DROP TABLE IF EXISTS plan_prices;

DROP TABLE IF EXISTS plan_config_options;

DROP TABLE IF EXISTS plans;

DROP TABLE IF EXISTS plan_groups;

/* Old configuration tables if they exist */
DROP TABLE IF EXISTS config_value_prices;

DROP TABLE IF EXISTS config_option_values;

DROP TABLE IF EXISTS config_options;

/* Old currency tables */
DROP TABLE IF EXISTS currency_logs;

DROP TABLE IF EXISTS countries;

DROP TABLE IF EXISTS currencies;

DROP TABLE IF EXISTS billing_cycles;

/* Old blog/content tables */
DROP TABLE IF EXISTS content_tag;

DROP TABLE IF EXISTS blog_tag;

DROP TABLE IF EXISTS tags;

DROP TABLE IF EXISTS contents;

DROP TABLE IF EXISTS blogs;

DROP TABLE IF EXISTS content_categories;

DROP TABLE IF EXISTS categories;

/* User role table only.
Existing users table is dropped below because
we are redesigning it together with roles. */
-- DROP TABLE IF EXISTS users;
-- DROP TABLE IF EXISTS roles;
/* System tables */
DROP TABLE IF EXISTS whmcs_sync_logs;

DROP TABLE IF EXISTS settings;

SET
    FOREIGN_KEY_CHECKS = 1;

/* =========================================================
2. PLAN GROUPS
========================================================= */
CREATE TABLE
    plan_groups (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        whmcs_gid INT UNSIGNED NULL,
        name VARCHAR(100) NOT NULL,
        slug VARCHAR(120) NOT NULL,
        description TEXT NULL,
        image VARCHAR(255) NULL,
        sort_order INT UNSIGNED NOT NULL DEFAULT 0,
        is_active TINYINT (1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_plan_groups_whmcs_gid (whmcs_gid),
        UNIQUE KEY uq_plan_groups_slug (slug),
        KEY idx_plan_groups_active_order (is_active, sort_order)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
3. PLANS
========================================================= */
CREATE TABLE
    plans (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        /*
         * Original WHMCS product ID.
         * This is the most important external mapping.
         */
        whmcs_pid INT UNSIGNED NOT NULL,
        plan_group_id BIGINT UNSIGNED NOT NULL,
        name VARCHAR(150) NOT NULL,
        slug VARCHAR(180) NOT NULL,
        product_url VARCHAR(255) NULL,
        type VARCHAR(50) NULL,
        module VARCHAR(100) NULL,
        pay_type VARCHAR(50) NULL,
        allow_quantity TINYINT (1) NOT NULL DEFAULT 0,
        quantity_available INT UNSIGNED NULL,
        short_description VARCHAR(500) NULL,
        description LONGTEXT NULL,
        image VARCHAR(255) NULL,
        is_featured TINYINT (1) NOT NULL DEFAULT 0,
        is_active TINYINT (1) NOT NULL DEFAULT 1,
        sort_order INT UNSIGNED NOT NULL DEFAULT 0,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_plans_whmcs_pid (whmcs_pid),
        UNIQUE KEY uq_plans_slug (slug),
        KEY idx_plans_group_active_order (plan_group_id, is_active, sort_order),
        KEY idx_plans_active_featured (is_active, is_featured, sort_order),
        KEY idx_plans_type_active (type, is_active),
        CONSTRAINT fk_plans_group FOREIGN KEY (plan_group_id) REFERENCES plan_groups (id) ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
4. CURRENCIES
========================================================= */
CREATE TABLE
    currencies (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        code CHAR(3) NOT NULL,
        name VARCHAR(80) NOT NULL,
        symbol VARCHAR(10) NULL,
        exchange_rate DECIMAL(18, 8) NULL,
        decimal_places TINYINT UNSIGNED NOT NULL DEFAULT 2,
        is_active TINYINT (1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_currencies_code (code),
        KEY idx_currencies_active (is_active)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
5. BILLING CYCLES
========================================================= */
CREATE TABLE
    billing_cycles (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        code VARCHAR(30) NOT NULL,
        name VARCHAR(50) NOT NULL,
        months SMALLINT UNSIGNED NOT NULL,
        sort_order INT UNSIGNED NOT NULL DEFAULT 0,
        is_active TINYINT (1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_billing_cycles_code (code),
        KEY idx_billing_cycles_active_order (is_active, sort_order)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
6. PLAN PRICES
========================================================= */
CREATE TABLE
    plan_prices (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        plan_id BIGINT UNSIGNED NOT NULL,
        currency_id BIGINT UNSIGNED NOT NULL,
        billing_cycle_id BIGINT UNSIGNED NOT NULL,
        price DECIMAL(15, 2) NULL,
        setup_fee DECIMAL(15, 2) NULL DEFAULT 0.00,
        discount_percentage DECIMAL(5, 2) NULL DEFAULT 0.00,
        is_available TINYINT (1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_plan_prices (plan_id, currency_id, billing_cycle_id),
        KEY idx_plan_prices_currency_cycle (currency_id, billing_cycle_id),
        KEY idx_plan_prices_plan_currency (plan_id, currency_id),
        KEY idx_plan_prices_render (currency_id, is_available, plan_id),
        CONSTRAINT fk_plan_prices_plan FOREIGN KEY (plan_id) REFERENCES plans (id) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_plan_prices_currency FOREIGN KEY (currency_id) REFERENCES currencies (id) ON DELETE RESTRICT ON UPDATE CASCADE,
        CONSTRAINT fk_plan_prices_billing_cycle FOREIGN KEY (billing_cycle_id) REFERENCES billing_cycles (id) ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
7. PLAN FEATURES
========================================================= */
CREATE TABLE
    plan_features (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        plan_id BIGINT UNSIGNED NOT NULL,
        name VARCHAR(150) NOT NULL,
        value VARCHAR(255) NULL,
        sort_order INT UNSIGNED NOT NULL DEFAULT 0,
        is_highlighted TINYINT (1) NOT NULL DEFAULT 0,
        is_active TINYINT (1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_plan_features_render (plan_id, is_active, sort_order),
        CONSTRAINT fk_plan_features_plan FOREIGN KEY (plan_id) REFERENCES plans (id) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
8. CONFIGURATION OPTIONS
========================================================= */
CREATE TABLE
    config_options (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        whmcs_config_id INT UNSIGNED NOT NULL,
        name VARCHAR(150) NOT NULL,
        type VARCHAR(50) NULL,
        is_required TINYINT (1) NOT NULL DEFAULT 0,
        is_active TINYINT (1) NOT NULL DEFAULT 1,
        sort_order INT UNSIGNED NOT NULL DEFAULT 0,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_config_options_whmcs_id (whmcs_config_id),
        KEY idx_config_options_active_order (is_active, sort_order)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
9. CONFIGURATION OPTION VALUES
========================================================= */
CREATE TABLE
    config_option_values (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        config_option_id BIGINT UNSIGNED NOT NULL,
        whmcs_option_id INT UNSIGNED NULL,
        name VARCHAR(150) NOT NULL,
        raw_name VARCHAR(255) NULL,
        sort_order INT UNSIGNED NOT NULL DEFAULT 0,
        is_active TINYINT (1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_config_option_value_whmcs (config_option_id, whmcs_option_id),
        KEY idx_config_option_values_render (config_option_id, is_active, sort_order),
        CONSTRAINT fk_config_option_values_option FOREIGN KEY (config_option_id) REFERENCES config_options (id) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
10. PLAN -> CONFIG OPTION
========================================================= */
CREATE TABLE
    plan_config_options (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        plan_id BIGINT UNSIGNED NOT NULL,
        config_option_id BIGINT UNSIGNED NOT NULL,
        is_required TINYINT (1) NOT NULL DEFAULT 0,
        sort_order INT UNSIGNED NOT NULL DEFAULT 0,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_plan_config_option (plan_id, config_option_id),
        KEY idx_plan_config_options_plan (plan_id, sort_order),
        CONSTRAINT fk_plan_config_options_plan FOREIGN KEY (plan_id) REFERENCES plans (id) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_plan_config_options_option FOREIGN KEY (config_option_id) REFERENCES config_options (id) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
11. CONFIGURATION VALUE PRICES
========================================================= */
CREATE TABLE
    config_value_prices (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        config_option_value_id BIGINT UNSIGNED NOT NULL,
        currency_id BIGINT UNSIGNED NOT NULL,
        billing_cycle_id BIGINT UNSIGNED NOT NULL,
        price DECIMAL(15, 2) NULL,
        setup_fee DECIMAL(15, 2) NULL DEFAULT 0.00,
        is_available TINYINT (1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_config_value_prices (
            config_option_value_id,
            currency_id,
            billing_cycle_id
        ),
        KEY idx_config_value_prices_currency_cycle (currency_id, billing_cycle_id),
        CONSTRAINT fk_config_value_prices_value FOREIGN KEY (config_option_value_id) REFERENCES config_option_values (id) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_config_value_prices_currency FOREIGN KEY (currency_id) REFERENCES currencies (id) ON DELETE RESTRICT ON UPDATE CASCADE,
        CONSTRAINT fk_config_value_prices_cycle FOREIGN KEY (billing_cycle_id) REFERENCES billing_cycles (id) ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
12. COUNTRIES
========================================================= */
CREATE TABLE
    countries (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        country_code CHAR(2) NOT NULL,
        alpha3_code CHAR(3) NULL,
        name VARCHAR(120) NOT NULL,
        native_name VARCHAR(150) NULL,
        capital VARCHAR(120) NULL,
        region VARCHAR(80) NULL,
        subregion VARCHAR(100) NULL,
        latitude DECIMAL(10, 6) NULL,
        longitude DECIMAL(10, 6) NULL,
        flag_emoji VARCHAR(20) NULL,
        flag_png VARCHAR(255) NULL,
        flag_svg VARCHAR(255) NULL,
        currency_id BIGINT UNSIGNED NULL,
        timezone VARCHAR(100) NULL,
        is_active TINYINT (1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_countries_code (country_code),
        KEY idx_countries_currency (currency_id),
        KEY idx_countries_active (is_active),
        CONSTRAINT fk_countries_currency FOREIGN KEY (currency_id) REFERENCES currencies (id) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
13. CONTENT CATEGORIES
========================================================= */
CREATE TABLE
    content_categories (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        parent_id BIGINT UNSIGNED NULL,
        name VARCHAR(150) NOT NULL,
        slug VARCHAR(180) NOT NULL,
        type ENUM ('blog', 'kb') NOT NULL,
        sort_order INT UNSIGNED NOT NULL DEFAULT 0,
        is_active TINYINT (1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_content_categories_slug (slug),
        KEY idx_content_categories_type_active (type, is_active, sort_order),
        KEY idx_content_categories_parent (parent_id),
        CONSTRAINT fk_content_categories_parent FOREIGN KEY (parent_id) REFERENCES content_categories (id) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
14. CONTENTS
========================================================= */
CREATE TABLE
    contents (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        type ENUM ('blog', 'kb') NOT NULL,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL,
        excerpt VARCHAR(500) NULL,
        content LONGTEXT NOT NULL,
        thumbnail VARCHAR(255) NULL,
        image_caption VARCHAR(500) NULL,
        category_id BIGINT UNSIGNED NULL,
        author_id BIGINT UNSIGNED NULL,
        status ENUM ('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
        published_at TIMESTAMP NULL,
        meta_title VARCHAR(255) NULL,
        meta_description VARCHAR(500) NULL,
        is_featured TINYINT (1) NOT NULL DEFAULT 0,
        sort_order INT UNSIGNED NOT NULL DEFAULT 0,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_contents_slug (slug),
        KEY idx_contents_listing (type, status, published_at),
        KEY idx_contents_category (category_id, type, status),
        KEY idx_contents_featured (type, is_featured, status, sort_order),
        KEY idx_contents_author (author_id),
        CONSTRAINT fk_contents_category FOREIGN KEY (category_id) REFERENCES content_categories (id) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
15. TAGS
========================================================= */
CREATE TABLE
    tags (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        slug VARCHAR(120) NOT NULL,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_tags_slug (slug),
        KEY idx_tags_name (name)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
16. CONTENT <-> TAG
========================================================= */
CREATE TABLE
    content_tag (
        content_id BIGINT UNSIGNED NOT NULL,
        tag_id BIGINT UNSIGNED NOT NULL,
        PRIMARY KEY (content_id, tag_id),
        KEY idx_content_tag_tag (tag_id, content_id),
        CONSTRAINT fk_content_tag_content FOREIGN KEY (content_id) REFERENCES contents (id) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_content_tag_tag FOREIGN KEY (tag_id) REFERENCES tags (id) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
17. ROLES
========================================================= */
-- CREATE TABLE roles (
--     id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
--     name VARCHAR(100) NOT NULL,
--     slug VARCHAR(100) NOT NULL,
--     description VARCHAR(255) NULL,
--     is_active TINYINT(1) NOT NULL DEFAULT 1,
--     created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
--     updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--         ON UPDATE CURRENT_TIMESTAMP,
--     PRIMARY KEY (id),
--     UNIQUE KEY uq_roles_slug (
--         slug
--     ),
--     KEY idx_roles_active (
--         is_active
--     )
-- ) ENGINE=InnoDB
--   DEFAULT CHARSET=utf8mb4
--   COLLATE=utf8mb4_unicode_ci;
/* =========================================================
18. USERS
========================================================= */
-- CREATE TABLE users (
--     id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
--     role_id BIGINT UNSIGNED NOT NULL,
--     name VARCHAR(150) NOT NULL,
--     email VARCHAR(255) NOT NULL,
--     password VARCHAR(255) NOT NULL,
--     email_verified_at TIMESTAMP NULL,
--     avatar VARCHAR(255) NULL,
--     bio TEXT NULL,
--     is_active TINYINT(1) NOT NULL DEFAULT 1,
--     last_login_at TIMESTAMP NULL,
--     created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
--     updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--         ON UPDATE CURRENT_TIMESTAMP,
--     PRIMARY KEY (id),
--     UNIQUE KEY uq_users_email (
--         email
--     ),
--     KEY idx_users_role_active (
--         role_id,
--         is_active
--     ),
--     CONSTRAINT fk_users_role
--         FOREIGN KEY (role_id)
--         REFERENCES roles(id)
--         ON DELETE RESTRICT
--         ON UPDATE CASCADE
-- ) ENGINE=InnoDB
--   DEFAULT CHARSET=utf8mb4
--   COLLATE=utf8mb4_unicode_ci;
/* =========================================================
19. SETTINGS
========================================================= */
CREATE TABLE
    settings (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        setting_key VARCHAR(150) NOT NULL,
        value LONGTEXT NULL,
        value_type ENUM (
            'string',
            'text',
            'integer',
            'decimal',
            'boolean',
            'json'
        ) NOT NULL DEFAULT 'string',
        setting_group VARCHAR(100) NULL,
        is_public TINYINT (1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_settings_key (setting_key),
        KEY idx_settings_group_public (setting_group, is_public)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
20. WHMCS SYNC LOGS
========================================================= */
CREATE TABLE
    whmcs_sync_logs (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        sync_type VARCHAR(50) NOT NULL,
        status ENUM ('started', 'success', 'partial', 'failed') NOT NULL,
        records_received INT UNSIGNED NOT NULL DEFAULT 0,
        records_created INT UNSIGNED NOT NULL DEFAULT 0,
        records_updated INT UNSIGNED NOT NULL DEFAULT 0,
        records_failed INT UNSIGNED NOT NULL DEFAULT 0,
        error_message TEXT NULL,
        started_at TIMESTAMP NULL,
        finished_at TIMESTAMP NULL,
        created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_whmcs_sync_logs_type_status (sync_type, status),
        KEY idx_whmcs_sync_logs_created (created_at)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

/* =========================================================
21. INITIAL BILLING CYCLES
========================================================= */
INSERT INTO
    billing_cycles (code, name, months, sort_order, is_active)
VALUES
    ('monthly', 'Monthly', 1, 1, 1),
    ('quarterly', 'Quarterly', 3, 2, 1),
    ('semiannually', 'Semi-Annually', 6, 3, 1),
    ('annually', 'Annually', 12, 4, 1),
    ('biennially', 'Biennially', 24, 5, 1),
    ('triennially', 'Triennially', 36, 6, 1);

/* =========================================================
22. INITIAL CURRENCIES
========================================================= */
INSERT INTO
    currencies (code, name, symbol, decimal_places, is_active)
VALUES
    ('INR', 'Indian Rupee', '₹', 2, 1),
    ('USD', 'US Dollar', '$', 2, 1),
    ('AED', 'UAE Dirham', 'د.إ.', 2, 1),
    ('EUR', 'Euro', '€', 2, 1),
    ('AUD', 'Australian Dollar', 'A$', 2, 1);

/* =========================================================
23. INITIAL ROLES
========================================================= */
-- INSERT INTO roles
-- (
--     name,
--     slug,
--     description,
--     is_active
-- )
-- VALUES
-- (
--     'Super Admin',
--     'super-admin',
--     'Full system access',
--     1
-- ),
-- (
--     'Admin',
--     'admin',
--     'Administrative access',
--     1
-- ),
-- (
--     'Editor',
--     'editor',
--     'Content management access',
--     1
-- ),
-- (
--     'Support',
--     'support',
--     'Support access',
--     1
-- ),
-- (
--     'Customer',
--     'customer',
--     'Customer account',
--     1
-- );