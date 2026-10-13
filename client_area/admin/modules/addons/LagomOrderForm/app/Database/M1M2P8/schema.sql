SET @column_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_NAME = 'LagomOrderForm_addons_settings'
    AND COLUMN_NAME = 'overrideColor'
);


SET @sql = IF(@column_exists = 0,
    'ALTER TABLE `LagomOrderForm_addons_settings` ADD COLUMN `overrideColor` VARCHAR(255) NULL',
    'SELECT "Column overrideColor already exists, skipping alteration" AS message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;