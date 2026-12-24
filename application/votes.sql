CREATE TABLE IF NOT EXISTS wsr_vote_pending (
    digest CHAR(64) PRIMARY KEY,
    site_key CHAR(64) NOT NULL,
    account_id BIGINT NOT NULL,
    username VARCHAR(64) NOT NULL,
    voter_hash CHAR(64) NOT NULL,
    expires_at BIGINT NOT NULL
    /*! , INDEX pending_expiration (expires_at) */
) /*! ENGINE=InnoDB */;

CREATE TABLE IF NOT EXISTS wsr_vote_rewards (
    site_key CHAR(64) NOT NULL,
    account_id BIGINT NOT NULL,
    voter_hash CHAR(64) NOT NULL,
    expires_at BIGINT NOT NULL,
    PRIMARY KEY (site_key, account_id),
    UNIQUE (site_key, voter_hash)
    /*! , INDEX reward_expiration (expires_at) */
) /*! ENGINE=InnoDB */;
