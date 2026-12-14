<?php
namespace GT\Dom\Test;

use GT\Dom\HTMLDocument;
use GT\Dom\XMLDocument;
use GT\Dom\ElementType;
use PHPUnit\Framework\TestCase;

class ElementContractTest extends TestCase {
	public function testElementKindsForLessCommonHtmlTags():void {
		$document = new HTMLDocument();
		$types = [
			"area" => ElementType::HTMLAreaElement,
			"head" => ElementType::HTMLHeadElement,
			"menu" => ElementType::HTMLMenuElement,
			"output" => ElementType::HTMLOutputElement,
			"p" => ElementType::HTMLParagraphElement,
			"br" => ElementType::HTMLBRElement,
			"dl" => ElementType::HTMLDListElement,
			"embed" => ElementType::HTMLEmbedElement,
			"h3" => ElementType::HTMLHeadingElement,
			"hr" => ElementType::HTMLHRElement,
			"map" => ElementType::HTMLMapElement,
			"media" => ElementType::HTMLMediaElement,
			"del" => ElementType::HTMLModElement,
			"ins" => ElementType::HTMLModElement,
		];
		foreach($types as $tag => $type) {
			self::assertSame($type, $document->createElement($tag)->elementType);
		}
	}

	public function testGenericElementClassAndIdRoundTrip():void {
		$document = new XMLDocument("<root/>");
		$element = $document->documentElement;
		self::assertSame("", $element->className);
		self::assertSame("", $element->id);
		$element->className = "one two";
		$element->id = "root-id";
		self::assertSame("one two", $element->className);
		self::assertSame("root-id", $element->id);
	}

	public function testTextParentElementTracksAttachmentAndRemoval():void {
		$document = new HTMLDocument();
		$text = $document->createTextNode("hello");
		self::assertNull($text->parentElement);
		$document->body->appendChild($text);
		self::assertSame($document->body, $text->parentElement);
		$text->remove();
		self::assertNull($text->parentElement);
	}

	public function testNamespacedAttributesRoundTripOnXmlElements():void {
		$document = new XMLDocument("<root/>");
		$element = $document->documentElement;
		$element->setAttributeNS("urn:example", "x:code", "123");
		self::assertSame("123", $element->getAttributeNS("urn:example", "code"));
		self::assertNull($element->getAttributeNS("urn:example", "missing"));
	}
	public function testConnectivityAccessorMatchesNativePropertyThroughTreeChanges():void {
		$document = new HTMLDocument();
		$element = $document->createElement("section");
		$child = $document->createElement("span");
		$element->appendChild($child);
		self::assertFalse($child->__prop_get_isConnected());
		self::assertSame($child->isConnected, $child->__prop_get_isConnected());
		$document->body->appendChild($element);
		self::assertTrue($child->__prop_get_isConnected());
		self::assertSame($child->isConnected, $child->__prop_get_isConnected());
		$element->remove();
		self::assertFalse($child->__prop_get_isConnected());
	}

	public function testProcessingInstructionEqualityIncludesTargetAndData():void {
		$document = new XMLDocument("<root/>");
		$instruction = $document->createProcessingInstruction("style", "theme=light");
		self::assertTrue($instruction->isEqualNode($document->createProcessingInstruction("style", "theme=light")));
		self::assertFalse($instruction->isEqualNode($document->createProcessingInstruction("style", "theme=dark")));
		self::assertFalse($instruction->isEqualNode($document->createProcessingInstruction("other", "theme=light")));
	}

}
