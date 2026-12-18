<?php
/** Optional public banner action, configured per site.
 * @author Derek Keats <derek@dkeats.com>
 */
if (empty($GLOBALS['kewl_entry_point_run'])) die('No direct access');
class bannercalltoaction extends ChisimbaObject
{
    public function show()
    {
        $config=$this->getObject('dbsysconfig','sysconfig');
        $label=trim((string)$config->getValue('TOOLBAR_BANNER_ACTION_LABEL','toolbar',''));
        $url=trim((string)$config->getValue('TOOLBAR_BANNER_ACTION_URL','toolbar',''));
        if($label===''||!$this->getObject('externalnavigation','toolbar')->validUrl($url)) return '';
        return '<a class="chisimba-site-banner__journey" href="'.htmlspecialchars($url,ENT_QUOTES,'UTF-8').'">'
            .$this->getObject('iconservice','ui')->render('heart',['decorative'=>true])
            .'<span>'.htmlspecialchars($label,ENT_QUOTES,'UTF-8').'</span></a>';
    }
}
