<?php
/**
 * ALIPAY API: datadigital.fincloud.generalsaas.ocr.llm.detect request
 *
 * @author auto create
 * @since 1.0, 2026-10-14 17:27:57
 */
class DatadigitalFincloudGeneralsaasOcrLlmDetectRequest
{
	/** 
	 * 指定需要提取的字段名称，类型为字符串数组，字段名可自定义，与 ocr_type 互不约束。传入非空数组时按指定字段结构化抽取；不传或传空数组时，按材料类型默认字段或通用模式抽取。
	 **/
	private $extractFields;
	
	/** 
	 * 二进制流图片，大小限制1M
	 **/
	private $fileContent;
	
	/** 
	 * 待识别图片的材料类型。传入枚举编码时按对应材料默认字段抽取；不传或传 OTHER 时使用通用识别模式。可通过 extract_fields 指定需要提取的字段。
	 **/
	private $ocrType;
	
	/** 
	 * 客户业务单据号，请保证幂等性。
	 **/
	private $outerOrderNo;
	
	/** 
	 * 大模型识别提示词
	 **/
	private $prompt;

	private $apiParas = array();
	private $terminalType;
	private $terminalInfo;
	private $prodCode;
	private $apiVersion="1.0";
	private $notifyUrl;
	private $returnUrl;
    private $needEncrypt=false;

	
	public function setExtractFields($extractFields)
	{
		$this->extractFields = $extractFields;
		$this->apiParas["extract_fields"] = $extractFields;
	}

	public function getExtractFields()
	{
		return $this->extractFields;
	}

	public function setFileContent($fileContent)
	{
		$this->fileContent = $fileContent;
		$this->apiParas["file_content"] = $fileContent;
	}

	public function getFileContent()
	{
		return $this->fileContent;
	}

	public function setOcrType($ocrType)
	{
		$this->ocrType = $ocrType;
		$this->apiParas["ocr_type"] = $ocrType;
	}

	public function getOcrType()
	{
		return $this->ocrType;
	}

	public function setOuterOrderNo($outerOrderNo)
	{
		$this->outerOrderNo = $outerOrderNo;
		$this->apiParas["outer_order_no"] = $outerOrderNo;
	}

	public function getOuterOrderNo()
	{
		return $this->outerOrderNo;
	}

	public function setPrompt($prompt)
	{
		$this->prompt = $prompt;
		$this->apiParas["prompt"] = $prompt;
	}

	public function getPrompt()
	{
		return $this->prompt;
	}

	public function getApiMethodName()
	{
		return "datadigital.fincloud.generalsaas.ocr.llm.detect";
	}

	public function setNotifyUrl($notifyUrl)
	{
		$this->notifyUrl=$notifyUrl;
	}

	public function getNotifyUrl()
	{
		return $this->notifyUrl;
	}

	public function setReturnUrl($returnUrl)
	{
		$this->returnUrl=$returnUrl;
	}

	public function getReturnUrl()
	{
		return $this->returnUrl;
	}

	public function getApiParas()
	{
		return $this->apiParas;
	}

	public function getTerminalType()
	{
		return $this->terminalType;
	}

	public function setTerminalType($terminalType)
	{
		$this->terminalType = $terminalType;
	}

	public function getTerminalInfo()
	{
		return $this->terminalInfo;
	}

	public function setTerminalInfo($terminalInfo)
	{
		$this->terminalInfo = $terminalInfo;
	}

	public function getProdCode()
	{
		return $this->prodCode;
	}

	public function setProdCode($prodCode)
	{
		$this->prodCode = $prodCode;
	}

	public function setApiVersion($apiVersion)
	{
		$this->apiVersion=$apiVersion;
	}

	public function getApiVersion()
	{
		return $this->apiVersion;
	}

  public function setNeedEncrypt($needEncrypt)
  {

     $this->needEncrypt=$needEncrypt;

  }

  public function getNeedEncrypt()
  {
    return $this->needEncrypt;
  }

}
