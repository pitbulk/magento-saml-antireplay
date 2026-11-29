<?php

namespace Pitbulk\Antireplay\Model\ResourceModel;

use \Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Assertion extends AbstractDb
{
    /**
     * Assertion Abstract Resource Constructor
     * @return void
     */
    protected function _construct()
    {
        $this->_init('saml2_assertion', 'id');
    }

    /**
     * Get assertion by AssertionId
     *
     * @param Pitbulk\Antireplay\Model\Assertion $assertion
     * @param string $assertionId
     * @return int
     */
    public function loadByAssertionId(\Pitbulk\Antireplay\Model\Assertion $assertion, $assertionId)
    {
        $connection = $this->getConnection();
        $bind = ['assertion_id' => $assertionId];
        $select = $connection->select()->from(
            $this->getTable('saml2_assertion'),
            ['id']
        )->where(
            'assertion_id = :assertion_id'
        );
        $assertionInternalId = $connection->fetchOne($select, $bind);

        if ($assertionInternalId) {
            $this->load($assertion, $assertionInternalId);
        } else {
            $assertion->setData([]);
        }

        return $this;
    }

    /**
     * Removes the assertions stored more than $maxAgeSeconds ago
     *
     * An assertion is only valid for a few minutes (NotOnOrAfter), so its ID does not need to be kept after that.
     *
     * @param int $maxAgeSeconds
     * @return int Number of entries removed
     */
    public function deleteExpired($maxAgeSeconds = 86400)
    {
        // Compared in SQL: created_at is filled by MySQL (CURRENT_TIMESTAMP) in the timezone of the session
        $seconds = max(0, (int) $maxAgeSeconds);

        return (int) $this->getConnection()->delete(
            $this->getTable('saml2_assertion'),
            'created_at < DATE_SUB(NOW(), INTERVAL ' . $seconds . ' SECOND)'
        );
    }
}
