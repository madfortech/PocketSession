<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/UserSession.php';

use PocketSession\UserSession;
use PocketTesting\Testing;

class UserSessionTest extends Testing
{
    public function run()
    {
        $this->testSessionStart();
        $this->testSetGet();
        $this->testHas();
        $this->testRemove();
        $this->testRegenerate();
        $this->testDestroy();
    }

    private function testSessionStart()
    {
        UserSession::start();
        $this->checkTrue(session_status() === PHP_SESSION_ACTIVE, "Session should start");
    }

    private function testSetGet()
    {
        UserSession::set("name", "PocketPHP");
        $this->checkEqual("PocketPHP", UserSession::get("name"), "Set/Get Works");
    }

    private function testHas()
    {
        UserSession::set("key", "val");
        $this->checkTrue(UserSession::has("key"), "Key should exist");
    }

    private function testRemove()
    {
        UserSession::set("temp", "abc");
        UserSession::remove("temp");
        $this->checkFalse(UserSession::has("temp"), "Key should be removed");
    }

    private function testRegenerate()
    {
        UserSession::start();
        $old = session_id();
        UserSession::regenerate();
        $this->checkTrue($old !== session_id(), "Session ID should change");
    }

    private function testDestroy()
    {
        UserSession::set("a", 1);
        UserSession::destroy();
        $this->checkTrue(!isset($_SESSION) || empty($_SESSION), "Destroy should clear session");
    }
}

$test = new UserSessionTest();
$test->run();
