CREATE TABLE IF NOT EXISTS wsr_limits (
    bucket CHAR(64) PRIMARY KEY,
    hits INT NOT NULL,
    expires_at BIGINT NOT NULL
) /*! ENGINE=InnoDB */;

CREATE TABLE IF NOT EXISTS wsr_tokens (
    digest CHAR(64) PRIMARY KEY,
    purpose VARCHAR(12) NOT NULL,
    account_id BIGINT NOT NULL,
    binding CHAR(64) NOT NULL,
    expires_at BIGINT NOT NULL,
    UNIQUE (account_id, purpose)
) /*! ENGINE=InnoDB */;
