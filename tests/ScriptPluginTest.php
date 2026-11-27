<?php

declare(strict_types=1);

namespace kim\present\singleton\tests;

use kim\present\singleton\HandSoundproof;
use kim\present\singleton\InstantFurnace;
use kim\present\singleton\InstantPickup;
use kim\present\singleton\ProtectItemFrame;
use kim\present\singleton\RubberBand;
use kim\present\singleton\StealHumanoidSkin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use pocketmine\block\tile\Furnace;
use pocketmine\entity\Skin;
use pocketmine\event\Event;
use pocketmine\event\Listener;
use pocketmine\network\mcpe\protocol\types\LevelSoundEvent;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\ScriptPluginLoader;
use pocketmine\Server;
use pocketmine\utils\Utils;
use function dirname;
use function str_repeat;
use function version_compare;

final class ScriptPluginTest extends TestCase{

    /** @return array<string, array{string, string}> */
    public static function scripts() : array{
        return [
            "HandSoundproof" => ["HandSoundproof", HandSoundproof::class],
            "InstantFurnace" => ["InstantFurnace", InstantFurnace::class],
            "InstantPickup" => ["InstantPickup", InstantPickup::class],
            "ProtectItemFrame" => ["ProtectItemFrame", ProtectItemFrame::class],
            "RubberBand" => ["RubberBand", RubberBand::class],
            "StealHumanoidSkin" => ["StealHumanoidSkin", StealHumanoidSkin::class],
        ];
    }

    #[DataProvider("scripts")]
    public function testHeaderAndMainClass(string $name, string $class) : void{
        $file = dirname(__DIR__) . "/$name.php";
        self::assertFileExists($file);

        $description = (new ScriptPluginLoader())->getPluginDescription($file);
        self::assertNotNull($description, "the header must parse");
        self::assertSame($name, $description->getName());
        self::assertSame($class, $description->getMain());
        self::assertSame(["5.51.0"], $description->getCompatibleApis());
        self::assertTrue(version_compare($description->getVersion(), "2.0.0", ">="));
        self::assertNotSame("", $description->getDescription());

        (new ScriptPluginLoader())->loadPlugin($file);
        self::assertTrue(class_exists($class, false));
        self::assertTrue(is_subclass_of($class, PluginBase::class));
    }

    /**
     * Every public method taking an event must be one the server can register: the event class has to exist and the
     * priority tag has to be valid.
     */
    #[DataProvider("scripts")]
    public function testEventHandlersAreRegistrable(string $name, string $class) : void{
        require_once dirname(__DIR__) . "/$name.php";
        $reflection = new \ReflectionClass($class);
        if(!$reflection->implementsInterface(Listener::class)){
            self::markTestSkipped("$name registers no events");
        }

        $handlers = 0;
        foreach($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method){
            $parameters = $method->getParameters();
            $type = count($parameters) === 1 ? $parameters[0]->getType() : null;
            if(!$type instanceof \ReflectionNamedType || $type->isBuiltin() || !is_subclass_of($type->getName(), Event::class)){
                continue;
            }
            ++$handlers;
            $tags = Utils::parseDocComment((string) $method->getDocComment());
            if(isset($tags["priority"])){
                self::assertContains($tags["priority"], ["LOWEST", "LOW", "NORMAL", "HIGH", "HIGHEST", "MONITOR"]);
            }
        }
        self::assertGreaterThan(0, $handlers);
    }

    public function testReflectedServerFieldsExist() : void{
        require_once dirname(__DIR__) . "/InstantFurnace.php";
        require_once dirname(__DIR__) . "/RubberBand.php";

        $furnace = new \ReflectionClass(Furnace::class);
        self::assertTrue($furnace->hasProperty(InstantFurnace::FIELD_COOK_TIME));
        self::assertTrue($furnace->hasProperty(InstantFurnace::FIELD_FUEL_TIME));
        self::assertSame("int", (string) $furnace->getProperty(InstantFurnace::FIELD_COOK_TIME)->getType());
        self::assertSame("int", (string) $furnace->getProperty(InstantFurnace::FIELD_FUEL_TIME)->getType());

        $server = new \ReflectionClass(Server::class);
        self::assertTrue($server->hasProperty(RubberBand::FIELD_MAX_PLAYERS));
        self::assertSame("int", (string) $server->getProperty(RubberBand::FIELD_MAX_PLAYERS)->getType());
    }

    public function testHandSounds() : void{
        require_once dirname(__DIR__) . "/HandSoundproof.php";
        self::assertTrue(HandSoundproof::isHandSound(LevelSoundEvent::ATTACK_NODAMAGE));
        self::assertTrue(HandSoundproof::isHandSound(LevelSoundEvent::ATTACK_STRONG));
        self::assertFalse(HandSoundproof::isHandSound(LevelSoundEvent::BREAK));
        self::assertFalse(HandSoundproof::isHandSound(""));
    }

    public function testProtectionModeCycle() : void{
        require_once dirname(__DIR__) . "/ProtectItemFrame.php";
        $mode = ProtectItemFrame::PROTECTED_NONE;
        $seen = [];
        for($i = 0; $i < 3; ++$i){
            $mode = ProtectItemFrame::nextMode($mode);
            $seen[] = $mode;
        }
        self::assertSame([ProtectItemFrame::PROTECTED_DROP, ProtectItemFrame::PROTECTED_ROTATE, ProtectItemFrame::PROTECTED_NONE], $seen);
        self::assertSame("world:1:-2:3", ProtectItemFrame::positionKey("world", 1, -2, 3));
    }

    public function testStealSkin() : void{
        require_once dirname(__DIR__) . "/StealHumanoidSkin.php";
        $own = new Skin("own", str_repeat("a", 64 * 32 * 4), "", "geometry.own", "");
        $npc = new Skin("npc", str_repeat("b", 64 * 64 * 4), "", "geometry.npc", "");

        $texture = StealHumanoidSkin::stealTexture($own, $npc);
        self::assertSame($npc->getSkinData(), $texture->getSkinData());
        self::assertSame("geometry.own", $texture->getGeometryName());
        self::assertNotSame("", $texture->getSkinId());

        $model = StealHumanoidSkin::stealModel($own, $npc);
        self::assertSame($own->getSkinData(), $model->getSkinData());
        self::assertSame("geometry.npc", $model->getGeometryName());
    }
}
