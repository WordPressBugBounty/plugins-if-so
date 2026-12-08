<?php
/**
 *Models a request to be passed to the context of the trigger service to allow if-so's triggers to work on current request or passed request passed via AJAX
 *
 * @author Nick Martianov
 *
 **/
namespace IfSo\PublicFace\Helpers\IfSoHttpGetRequest;

class IfSoHttpGetRequest{
    private string $requestURL;
    private array $params;
    private string $requestType;
    private string $referrer = '';

    private function __construct(?string $url,?string $referrer){
        if($url!==null){
            $this->requestURL = $url;
            $this->params = $this->getParamsFromURL($url);
            $this->referrer = (string) $referrer;
            $this->requestType = 'AJAX';
        }
        else{
            $this->requestURL = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
            $this->params = stripslashes_deep($_GET);   //GET params can be arrays as well
            $this->referrer = '';
            if (isset($_SERVER['HTTP_REFERER']))
                $this->referrer = $_SERVER['HTTP_REFERER'];
            $this->requestType = 'pageload';
        }

        $this->requestURL = urldecode($this->requestURL);
        array_walk_recursive($this->params,function (&$param){
            $param = is_string($param) ? urldecode($param) : $param;
        });
    }

    public static function create($url=null, $referrer = ''):IfSoHttpGetRequest{
        return new IfSoHttpGetRequest($url,$referrer);
    }

    private function getParamsFromURL($url):array{
        $ret = [];
        $comp = parse_url($url);
        if(!empty($comp['query'])){
            parse_str($comp['query'],$ret);
        }
        return $ret;
    }

    public function getRequestURL():string{
        return $this->requestURL;
    }


    public function getParam($paramName){
        if(isset($this->params[$paramName])){
            return $this->params[$paramName];
        }
        return null;
    }

    public function getParams():array{
        return $this->params;
    }

    public function getRequestType():string{
        return $this->requestType;
    }

    public function getReferrer():string{
        return $this->referrer;
    }
}