<?php
/** Public banner action validation. @author Derek Keats <derek@dkeats.com> */
$GLOBALS['kewl_entry_point_run']=true;
class dbTable {}
require dirname(__DIR__).'/classes/externalnavigation_class_inc.php';
class ChisimbaObject {
    public $values=[];
    public function getObject($name,$module){
        if($name==='dbsysconfig')return new class($this->values){public function __construct(private array $v){} public function getValue($k,$m,$d){return $this->v[$k]??$d;}};
        if($name==='externalnavigation')return new externalnavigation();
        return new class{public function render($n,$o){return '<svg aria-hidden="true"></svg>';}};
    }
}
require dirname(__DIR__).'/classes/bannercalltoaction_class_inc.php';
$s=new bannercalltoaction();
if($s->show()!=='')throw new RuntimeException('Unconfigured sites must remain unchanged');
$s->values=['TOOLBAR_BANNER_ACTION_LABEL'=>'Support <Birds>','TOOLBAR_BANNER_ACTION_URL'=>'javascript:alert(1)'];
if($s->show()!=='')throw new RuntimeException('Unsafe destination rendered');
$s->values['TOOLBAR_BANNER_ACTION_URL']='https://learnthebirds.com/index.php?module=shop&action=catalogue';
$html=$s->show();
if(!str_contains($html,'Support &lt;Birds&gt;')||!str_contains($html,'module=shop&amp;action=catalogue'))throw new RuntimeException('Escaping failed');
echo "PASS: unset banner hidden, unsafe URL rejected, public label and destination escaped\n";
