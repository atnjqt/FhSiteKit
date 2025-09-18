<?php
/**
 * Farther Horizon Site Kit
 *
 * @link       http://github.com/alanwagner/FhSiteKit for the canonical source repository
 * @copyright Copyright (c) 2013 Farther Horizon SARL (http://www.fartherhorizon.com)
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GPLv3 License
 * @author    Alan Wagner (mail@alanwagner.org)
 */

namespace FhSiteKit\FhskCore\View\Helper;

use FhSiteKit\FhskCore\Site as FhskSite;
// Removed ServiceLocatorAwareInterface and ServiceLocatorInterface usage
use Laminas\View\Helper\AbstractHelper;

/**
 * Helper to provide Site properties to the view
 */
class Site extends AbstractHelper
{
    /**
     * Invokable property to get the starting path for the Site's URLs.
     *
     * The first element of the returned path is the siteKey.
     *
     * @var string
     */
    const PROP_PATH = 'path';

    /**
     * Invokable property to get the Site name
     * @var string
     */
    const PROP_NAME = 'name';


    /**
     * @var FhskSite
     */
    protected $fhskSite;

    /**
     * Constructor with dependency injection
     *
     * @param FhskSite $fhskSite
     */
    public function __construct(FhskSite $fhskSite)
    {
        $this->fhskSite = $fhskSite;
    }

    /**
     * Provide Site properties to the view
     * @param string $prop  One of: 'path', 'name'
     * @return string
     */
    public function __invoke($prop)
    {
        switch ($prop) {
            case self::PROP_PATH:
                return FhskSite::getKey();
            case self::PROP_NAME:
                return $this->fhskSite->getName();
            default:
                return null;
        }
    }

    // Service locator methods removed for Laminas best practices
}
