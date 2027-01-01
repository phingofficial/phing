P     H     I     N     G
=========================


xxxx, 2027 - Phing 3.2.0
------------------------
NOTE: This version of Phing requires PHP 8.2 or later!

This release fixes several bugs that could delete or lose files. On Windows,
`<delete dir="...">` no longer deletes the files behind a directory junction,
and on all platforms `<symlink overwrite="true">` no longer deletes the files
behind links inside the directory it replaces. `<move>` no longer loses the
contents of a directory when you use a filter chain, moves only the files in a
filelist instead of the whole directory, and can move a complete fileset into an
existing directory. `<copy>` and `<move>` no longer turn links to directories
into empty files when you use a filter chain, and
`<copy preservepermissions="false">` no longer changes the permissions of the
files and directories that links point to.

Phing also works better on Windows. `phing.bat` now returns a non-zero exit code
when a build fails, so a CI job that used to hide a failed build may now fail.
`<exec>` and `<apply>` no longer wait for commands started with `spawn="true"`,
`<open>` can open files and URLs, and `<delete>` can remove read-only files and
links to directories.

Feb. 6, 2026 - Phing 3.1.2
--------------------------

The following issues and pull requests were closed in this release:

* Allow Symfony 8 [\#1975](https://github.com/phingofficial/phing/issues/1975)
* More strict ChmodTask [\#1971](https://github.com/phingofficial/phing/pull/1971)

Dec. 21, 2025 - Phing 3.1.1
---------------------------

The following issues and pull requests were closed in this release:

* Removing unnecessary xdg-open  [\#1972](https://github.com/phingofficial/phing/pull/1972)
* Fix option help message of `-inputhandler` [\#1970](https://github.com/phingofficial/phing/pull/1970)
* Use PHP_CodeSniffer-specific annotations as needed [\#1968](https://github.com/phingofficial/phing/pull/1968)
* Adopt PHP 8.5 [\#1964](https://github.com/phingofficial/phing/issues/1964)
* Outdated Symfony version in V3.1.0 [\#1961](https://github.com/phingofficial/phing/issues/1961)
* Fix deprecation warning for $searchForThis [\#1950](https://github.com/phingofficial/phing/pull/1950)
* deprecation warning when shell-completion runs (PR with fix provided) [\#1949](https://github.com/phingofficial/phing/issues/1949)
* Fix Grammar for fail element [\#1948](https://github.com/phingofficial/phing/pull/1948)
* Fix Grammar for delete [\#1947](https://github.com/phingofficial/phing/pull/1947)
* Fix Grammar for XsltTask - be a real child of CopyTask and fix missing verbose attribute [\#1946](https://github.com/phingofficial/phing/pull/1946)
* Fix Grammar for runtarget: add missing element [\#1945](https://github.com/phingofficial/phing/pull/1945)
* Fix Grammar for Fileset element: selector element made optional and selectors added [\#1944](https://github.com/phingofficial/phing/pull/1944)
* Fix echoxml definition in phing-grammar.rng [\#1942](https://github.com/phingofficial/phing/pull/1942)
* Fix Grammar: composerTask attributes are each optional [\#1941](https://github.com/phingofficial/phing/pull/1941)
* phing-grammar.rng: Fix optional attributes in different tasks [\#1940](https://github.com/phingofficial/phing/pull/1940)
* Allow Symfony 7 for required Symfony components [\#1939](https://github.com/phingofficial/phing/pull/1939)

Jul. 25, 2025 - Phing 3.1.0
---------------------------

NOTE: This version of Phing requires PHP 8.1 or later!

The following issues and pull requests were closed in this release:

* PDOSQLExecTask doesn't support the 'encoding' attribute [\#1932](https://github.com/phingofficial/phing/issues/1932)
* Refactor creation of `phing.startTime` property [\#1928](https://github.com/phingofficial/phing/pull/1928)
* Fix filename uniqueness when using TempfileTask [\#1917](https://github.com/phingofficial/phing/pull/1917)
* Phing 3.* and PHPUnit 12.* impossible to use together [\#1914](https://github.com/phingofficial/phing/issues/1914)
* Remove HipChatTask [\#1904](https://github.com/phingofficial/phing/pull/1904)
* Cache Phing::phingVersion() and add cached Phing::phingShortVersion() method [\#1900](https://github.com/phingofficial/phing/pull/1900)
* Added test case for numeric case values in SwitchTask [\#1899](https://github.com/phingofficial/phing/pull/1899)
* Fix fileset excludefile [\#1892](https://github.com/phingofficial/phing/pull/1892)
* v3 Upgrade: $excludesFile must be of type Phing\Io\File, string given [\#1890](https://github.com/phingofficial/phing/issues/1890)
* Error on using switch statement "Value is required for case"  [\#1889](https://github.com/phingofficial/phing/issues/1889)
* fixed some PHP8.4 deprecations [\#1888](https://github.com/phingofficial/phing/pull/1888)
* Use getenv() function instead of $_ENV global variable. [\#1887](https://github.com/phingofficial/phing/pull/1887)
* Regression: empty argument in ExecTask cannot be escaped [\#1839](https://github.com/phingofficial/phing/issues/1839)
* Fix(Task/Ext/Archive/ZipTask): Preseves directories' permissions in zip [\#1820](https://github.com/phingofficial/phing/pull/1820)
* ZipTask stores directories with 777 permission [\#1817](https://github.com/phingofficial/phing/issues/1817)
* Error with MkdirTask [\#1619](https://github.com/phingofficial/phing/issues/1619)

Dec. 4, 2024 - Phing 3.0.1
--------------------------

The following issues and pull requests were closed in this release:

* Fixed failing dependabot workflow runs [\#1886](https://github.com/phingofficial/phing/pull/1886)
* Fixes deprecated warnings in PHP 8.4 [\#1877](https://github.com/phingofficial/phing/pull/1877)
* Introduce DisguiseLogger [\#1868](https://github.com/phingofficial/phing/pull/1868)
* [ReplaceRegexpTask] Added `flags` attribute [\#1867](https://github.com/phingofficial/phing/pull/1867)
* [ReplaceRegexpTask] Added failOnError support [\#1866](https://github.com/phingofficial/phing/pull/1866)
* Allow new version of sebastian/version for phpunit 11 compatibility [\#1864](https://github.com/phingofficial/phing/pull/1864)
* SassTask doesn't always show downstream errors (was SassCompiler ignores `style`) [\#1863](https://github.com/phingofficial/phing/issues/1863)
* FileSet erroronmissingdir attribute does not work [\#1856](https://github.com/phingofficial/phing/issues/1856)
* Update SonarTask.php [\#1855](https://github.com/phingofficial/phing/pull/1855)
* Some phing tasks require the Intl extension but the dependency is not declared [\#1840](https://github.com/phingofficial/phing/issues/1840)
* No new line between call with RetryTask [\#1830](https://github.com/phingofficial/phing/issues/1830)
* Allow Symfony 7 [\#1829](https://github.com/phingofficial/phing/pull/1829)

May 1, 2024 - Phing 3.0.0
-------------------------

Finally, the first stable release of Phing 3.0 is here!

Please refer to the [upgrade guide](UPGRADING.md) to read all about (backwards incompatible) changes from Phing 2.0 to Phing 3.0.

The following issues and pull requests were closed in this release:

* Fix(php-cs-fixer.dist.php): Use absolute paths from __DIR__ [\#1819](https://github.com/phingofficial/phing/pull/1819)
* gitdescribe outputProperty spurious EOL character captured in property [\#1814](https://github.com/phingofficial/phing/issues/1814)
* Property File Loading Order and Variable Reference Issue [\#1784](https://github.com/phingofficial/phing/issues/1784)
* Found unconstructed IntlDateFormatter [\#1783](https://github.com/phingofficial/phing/issues/1783)
* Add a passthru attribute to PHPStanTask so it can print errors [\#1767](https://github.com/phingofficial/phing/issues/1767)

Nov 11, 2023 - Phing 3.0.0 rc6
------------------------------

The following issues and pull requests were closed in this release:

* Replacetokens treating values as boolean [\#1719](https://github.com/phingofficial/phing/issues/1719)

May 9, 2023 - Phing 3.0.0 rc5
-----------------------------

The following issues and pull requests were closed in this release:

* Remove phpcpd and phploc tasks [\#1708](https://github.com/phingofficial/phing/issues/1708)
* Add all task-related require-dev dependencies to suggest section in composer.json [\#1704](https://github.com/phingofficial/phing/issues/1704)
* `phploc/phploc` dependency in `require` blocks upgrade to PHPUnit 10+ [\#1703](https://github.com/phingofficial/phing/issues/1703)
* Migrate to monorepo [\#1693](https://github.com/phingofficial/phing/issues/1693)
* Regression in XmlPropertyTask RC3 -> RC4 [\#1692](https://github.com/phingofficial/phing/issues/1692)
* Fix XmlPropertyTask [\#1691](https://github.com/phingofficial/phing/pull/1691)
* Document sanitizing of text in Append task [\#1673](https://github.com/phingofficial/phing/issues/1673)
* Roll-out `pharLocation` "hack" to other tasks [\#1663](https://github.com/phingofficial/phing/issues/1663)

Jan. 20, 2023 - Phing 3.0.0 rc4
-------------------------------

The following issues and pull requests were closed in this release:

* XML\RNG Validation Wierdness [\#1688](https://github.com/phingofficial/phing/issues/1688)
* Uncaught Error: Call to undefined method ReflectionUnionType::isBuiltin() [\#1686](https://github.com/phingofficial/phing/issues/1686)
* FilesystemIterator bug in PHP 8.2 [\#1685](https://github.com/phingofficial/phing/pull/1685)
* TstampTask with ICU syntax [\#1683](https://github.com/phingofficial/phing/pull/1683)
* TstampTask impacted by deprecation [\#1682](https://github.com/phingofficial/phing/issues/1682)
* Fix wrong boolean handling [\#1680](https://github.com/phingofficial/phing/pull/1680)
* Update to 'symfony/yaml ^6' [\#1679](https://github.com/phingofficial/phing/issues/1679)
* Update VisualizerTask tests [\#1676](https://github.com/phingofficial/phing/pull/1676)
* Add support for PHP 8.1 [\#1674](https://github.com/phingofficial/phing/pull/1674)
* fixing DirSet toString returning files [\#1670](https://github.com/phingofficial/phing/pull/1670)
* DirSet toString returns files [\#1669](https://github.com/phingofficial/phing/issues/1669)
* Remove deprecated `command` attribute from ExecTask [\#1662](https://github.com/phingofficial/phing/issues/1662)
* Symfony console 6 support [\#1659](https://github.com/phingofficial/phing/pull/1659)
* Enable symfony 6 support [\#1658](https://github.com/phingofficial/phing/pull/1658)
* Missing php namespace in phpunit-noframes.xsl for phing-3.0.0-RC3.phar release [\#1656](https://github.com/phingofficial/phing/issues/1656)
* Type hasfreespace condition [\#1653](https://github.com/phingofficial/phing/pull/1653)
* PHP 8.1 compatibility [\#1652](https://github.com/phingofficial/phing/pull/1652)
* Update PHP requirement in Phar manifest [\#1650](https://github.com/phingofficial/phing/pull/1650)
* Align usage [\#1648](https://github.com/phingofficial/phing/pull/1648)
* Upgrading filesize [\#1644](https://github.com/phingofficial/phing/pull/1644)
* Add ExecTask suggestions [\#1643](https://github.com/phingofficial/phing/pull/1643)
* Fix PHP 8.1 tests and confirm compatibility [\#1642](https://github.com/phingofficial/phing/issues/1642)
* Finalize UPGRADING.md document [\#1640](https://github.com/phingofficial/phing/issues/1640)
* bump version phing/task-jshint in composer.lock  [\#1639](https://github.com/phingofficial/phing/issues/1639)
* Suggestions for ExecTask [\#1638](https://github.com/phingofficial/phing/issues/1638)
* Fix open task test [\#1637](https://github.com/phingofficial/phing/pull/1637)
* Spawn open task [\#1636](https://github.com/phingofficial/phing/pull/1636)
* Add tests for StringHelper [\#1603](https://github.com/phingofficial/phing/pull/1603)
* Fix XmlLintTask error handler [\#1599](https://github.com/phingofficial/phing/pull/1599)

Sep. 9, 2021 - Phing 3.0.0 rc3
------------------------------

The following issues and pull requests were closed in this release:

* [stopwatch] Added test and cleanup. [\#1635](https://github.com/phingofficial/phing/pull/1635)
* [pdosqlexec] Using traits [\#1634](https://github.com/phingofficial/phing/pull/1634)
* [pdosqlexec] Added failOnConnectionError / Removed obsolete caching attribute [\#1632](https://github.com/phingofficial/phing/pull/1632)
* [pdosqlexec] Added more attributes. [\#1631](https://github.com/phingofficial/phing/pull/1631)
* [delete] Removed duplicated log entry [\#1630](https://github.com/phingofficial/phing/pull/1630)
* [mkdir] Fixed PHP 8 compat [\#1629](https://github.com/phingofficial/phing/pull/1629)
* [pdosqlexec] Fixed PHP 8 compat, Code Cleanup and tests [\#1628](https://github.com/phingofficial/phing/pull/1628)
* Error with MkdirTask [\#1619](https://github.com/phingofficial/phing/issues/1619)
* Remove the default value before the required parameter. [\#1618](https://github.com/phingofficial/phing/pull/1618)
* Add OpenTask [\#1617](https://github.com/phingofficial/phing/pull/1617)
* Add support for formatter nested tag to the phpcs task [\#1614](https://github.com/phingofficial/phing/pull/1614)
* bump version phing/task-svn in composer.lock [\#1613](https://github.com/phingofficial/phing/issues/1613)

Aug. 31, 2021 - Phing 2.17.0
----------------------------

This patch release fixes some PHP 8.0 compatibility issues.

Jun. 28, 2021 - Phing 3.0.0 rc2
-------------------------------

The following issues and pull requests were closed in this release:

* Add support for setting standard, outfile and format to phpcs task [\#1612](https://github.com/phingofficial/phing/pull/1612)
* Update SizeSelector schema [\#1611](https://github.com/phingofficial/phing/pull/1611)
* [core] Updated dependencies [\#1593](https://github.com/phingofficial/phing/pull/1593)
* [core] Added additional tests [\#1592](https://github.com/phingofficial/phing/pull/1592)
* [XmlLogger] cleanup [\#1591](https://github.com/phingofficial/phing/pull/1591)
* [core] Added openssl and phar.readonly to pipeline [\#1590](https://github.com/phingofficial/phing/pull/1590)
* [PharPackageTask] Added attributes to test build [\#1589](https://github.com/phingofficial/phing/pull/1589)
* [core] Fixed ExtendedFileStream register wrapper [\#1588](https://github.com/phingofficial/phing/pull/1588)
* [core] Cleanup some tests. [\#1587](https://github.com/phingofficial/phing/pull/1587)
* [Location] Added test [\#1586](https://github.com/phingofficial/phing/pull/1586)
* Refactoring how Phing handles boolean strings [\#1584](https://github.com/phingofficial/phing/pull/1584)
* Use constant for buildfile name [\#1583](https://github.com/phingofficial/phing/pull/1583)
* Scrutinizer issue fixes [\#1581](https://github.com/phingofficial/phing/pull/1581)
* Scrutinizer issue fixes [\#1580](https://github.com/phingofficial/phing/pull/1580)
* Scrutinizer issue fixes [\#1579](https://github.com/phingofficial/phing/pull/1579)
* Scrutinizer issue fixes [\#1578](https://github.com/phingofficial/phing/pull/1578)
* Scrutinizer issue fixes [\#1577](https://github.com/phingofficial/phing/pull/1577)
* [core] Scrutinizer issue fixes [\#1576](https://github.com/phingofficial/phing/pull/1576)
* [XmlLintTask] Added error logs. [\#1575](https://github.com/phingofficial/phing/pull/1575)
* [core] Fixed slack url and added security advisor dependency [\#1574](https://github.com/phingofficial/phing/pull/1574)
* [core] Updated Deps - added funding to composer [\#1573](https://github.com/phingofficial/phing/pull/1573)
* [core] Updated deps [\#1572](https://github.com/phingofficial/phing/pull/1572)
* [core] Code cleanup on test files [\#1570](https://github.com/phingofficial/phing/pull/1570)
* php-cs-fixer fixed covers [\#1568](https://github.com/phingofficial/phing/pull/1568)
* [core] php-cs-fixer run [\#1566](https://github.com/phingofficial/phing/pull/1566)
* [core] Moved test classes to own namespace `Phing\Test\` [\#1565](https://github.com/phingofficial/phing/pull/1565)
* [FileUtils] split up long method [\#1564](https://github.com/phingofficial/phing/pull/1564)
* [core] PHP compat issues [\#1563](https://github.com/phingofficial/phing/pull/1563)
* Add comment in test to prevent php8.1 compat issue [\#1562](https://github.com/phingofficial/phing/pull/1562)
* Update documentation links [\#1561](https://github.com/phingofficial/phing/pull/1561)
* [condition] Added phpversion condition [\#1560](https://github.com/phingofficial/phing/pull/1560)
* [core] Removed unused exception classes [\#1559](https://github.com/phingofficial/phing/pull/1559)
* [core]Moved Timer function to DefaultClock [\#1558](https://github.com/phingofficial/phing/pull/1558)
* [Logger] Fixed StatisticsReport [\#1557](https://github.com/phingofficial/phing/pull/1557)
* [core] Removed deprecated NullPointerException.php [\#1556](https://github.com/phingofficial/phing/pull/1556)
* Updated PEAR\Exception -> composer update [\#1555](https://github.com/phingofficial/phing/pull/1555)
* Add days and hours to `DefaultLogger::formatTime` method [\#1554](https://github.com/phingofficial/phing/pull/1554)
* Update report bugs to use issues link [\#1551](https://github.com/phingofficial/phing/pull/1551)
* Remove currentTimeMillis [\#1545](https://github.com/phingofficial/phing/pull/1545)
* Fix "depends on" in target list [\#1544](https://github.com/phingofficial/phing/pull/1544)
* [ReflexiveTask] Call to a member function isDirectory() on null [\#1540](https://github.com/phingofficial/phing/issues/1540)

Feb. 17, 2021 - Phing 3.0.0 rc1
-------------------------------

The following issues and pull requests were closed in this release:

 * [ReflexiveTask] Added exception for missing filterchain [\#1538](https://github.com/phingofficial/phing/pull/1538)
 * [ReflexiveTask] Fixed behavior, if file attribute points to a directory. [\#1537](https://github.com/phingofficial/phing/pull/1537)
 * [PropertySelector] Fixed group selection [\#1536](https://github.com/phingofficial/phing/pull/1536)
 * [core] Fixed deprecation warnings - PHP ^8.1 [\#1535](https://github.com/phingofficial/phing/pull/1535)
 * [TryCatchTask] Rectify the logic of the "finally" clause [\#1534](https://github.com/phingofficial/phing/pull/1534)
 * [PhingTask] Fixed dot notation [\#1533](https://github.com/phingofficial/phing/pull/1533)
 * Fix PhpEvalTask bugs with functions taking scalar and multidimensional array params [\#1531](https://github.com/phingofficial/phing/pull/1531)
 * Moved aws related tasks to own repo [\#1530](https://github.com/phingofficial/phing/pull/1530)
 * Moved SassTask to own repo [\#1529](https://github.com/phingofficial/phing/pull/1529)
 * Moved PhpUnitTask to own repo [\#1528](https://github.com/phingofficial/phing/pull/1528)
 * Moved SonarTask to own repo [\#1527](https://github.com/phingofficial/phing/pull/1527)
 * Moved analyzer tasks to own repo [\#1526](https://github.com/phingofficial/phing/pull/1526)
 * Moved http tasks to own repo. [\#1523](https://github.com/phingofficial/phing/pull/1523)
 * Move pdo tasks and path-as-package task to system scope [\#1521](https://github.com/phingofficial/phing/pull/1521)
 * Moved svn tasks to own repo [\#1520](https://github.com/phingofficial/phing/pull/1520)
 * [core] Moved XmlPropertyTask and PharMetadata to system tasks. [\#1519](https://github.com/phingofficial/phing/pull/1519)
 * [core] Move archive tasks [\#1518](https://github.com/phingofficial/phing/pull/1518)
 * Moved DbdeployTask to own repo [\#1516](https://github.com/phingofficial/phing/pull/1516)
 * Rename "master" branch to "main" [\#1514](https://github.com/phingofficial/phing/issues/1514)
 * Moved VisualizerTask to own repo [\#1513](https://github.com/phingofficial/phing/pull/1513)
 * Moved inifile task to own repo [\#1512](https://github.com/phingofficial/phing/pull/1512)
 * [SassTask] [core] - Fixed Filesystem::listContents for numeric filenames. [\#1511](https://github.com/phingofficial/phing/pull/1511)
 * Removed unused imports [\#1510](https://github.com/phingofficial/phing/pull/1510)
 * Use Phing\Type\Element\.*Aware traits [\#1508](https://github.com/phingofficial/phing/pull/1508)
 * Finalize namespace-ification [\#1506](https://github.com/phingofficial/phing/pull/1506)
 * Moved git tasks to own repo [\#1505](https://github.com/phingofficial/phing/pull/1505)
 * Moved HG tasks to own repo [\#1504](https://github.com/phingofficial/phing/pull/1504)
 * Fixed windows line ending issue [\#1500](https://github.com/phingofficial/phing/pull/1500)
 * Fixed line ending issue on windows [\#1499](https://github.com/phingofficial/phing/pull/1499)
 * excludesfile example [\#1498](https://github.com/phingofficial/phing/issues/1498)
 * Updated composer dependencies [\#1496](https://github.com/phingofficial/phing/pull/1496)
 * Added ModifiedSelector. [\#1487](https://github.com/phingofficial/phing/pull/1487)
 * [PHPUnitTask] Removed PHPUnitTestRunner7 [\#1486](https://github.com/phingofficial/phing/pull/1486)
 * [Pear*] Removed unused test xml file. [\#1485](https://github.com/phingofficial/phing/pull/1485)
 * [phploc] Fixed test case. [\#1484](https://github.com/phingofficial/phing/pull/1484)
 * [phploc] Json formatter not tested [\#1483](https://github.com/phingofficial/phing/issues/1483)
 * Size helper [\#1482](https://github.com/phingofficial/phing/pull/1482)
 * [PatternSet] Simplified __toString method. [\#1481](https://github.com/phingofficial/phing/pull/1481)
 * Standardize file size units [\#1480](https://github.com/phingofficial/phing/issues/1480)
 * [core] Fixed codecoverage in action with latest ubuntu [\#1478](https://github.com/phingofficial/phing/pull/1478)
 * Show suggestion on unknown target [\#1477](https://github.com/phingofficial/phing/pull/1477)
 * [BindTargets] Added BindTargets Task [\#1476](https://github.com/phingofficial/phing/pull/1476)
 * Changed build trigger handling [\#1474](https://github.com/phingofficial/phing/pull/1474)
 * [DateSelector] Add tests and correct behavior [\#1473](https://github.com/phingofficial/phing/pull/1473)
 * [core] Fixed delta in TimerTest.php [\#1471](https://github.com/phingofficial/phing/pull/1471)
 * [core] Move internal build steps from travis to github [\#1470](https://github.com/phingofficial/phing/pull/1470)
 * Updated Dependencies [\#1469](https://github.com/phingofficial/phing/pull/1469)
 * Changed arg passed to phploc [\#1457](https://github.com/phingofficial/phing/pull/1457)
 * Add tests and correct TouchTask behavior [\#1456](https://github.com/phingofficial/phing/pull/1456)
 * [PHPUnitTask] Added haltondefect argument [\#1455](https://github.com/phingofficial/phing/pull/1455)
 * [TouchTask] Test doesn't check that files were created with the correct timestamp [\#1454](https://github.com/phingofficial/phing/issues/1454)
 * [TouchTask] millis attribute leads to invalid dates [\#1453](https://github.com/phingofficial/phing/issues/1453)
 * [TouchTask] allows invalid datetime values to be specified [\#1452](https://github.com/phingofficial/phing/issues/1452)
 * [PHPUnitTask] Fixed processIsolation setting [\#1451](https://github.com/phingofficial/phing/pull/1451)
 * [PHPUnitTask] renamed formatter [\#1448](https://github.com/phingofficial/phing/pull/1448)
 * [core] Removed unused excludes in test build. [\#1447](https://github.com/phingofficial/phing/pull/1447)
 * [core] Work on PHP 8 [\#1445](https://github.com/phingofficial/phing/pull/1445)
 * [DeleteTask] Fixed that only variables can be passed by reference. [\#1444](https://github.com/phingofficial/phing/pull/1444)
 * [PHPUnitTask] Removed includes [\#1443](https://github.com/phingofficial/phing/pull/1443)
 * [core] Fixed tests [\#1442](https://github.com/phingofficial/phing/pull/1442)
 * [core] Added PHP 8.0 and 8.1 snapshot to travis [\#1441](https://github.com/phingofficial/phing/pull/1441)
 * Fix deprecated ReflectionParameter::getClass() [\#1440](https://github.com/phingofficial/phing/pull/1440)
 * [PlainPHPUnitResultFormatter] Added risky counter [\#1439](https://github.com/phingofficial/phing/pull/1439)
 * [PHPUnitResultFormatter] Added risky test counter to summary [\#1438](https://github.com/phingofficial/phing/pull/1438)
 * [CoverageMergerTask] Fixed code coverage handling [\#1437](https://github.com/phingofficial/phing/pull/1437)
 * Add new optional clover-html formatter. [\#1436](https://github.com/phingofficial/phing/pull/1436)
 * [PHPUnitResultFormatter] Added warning and risky counter [\#1435](https://github.com/phingofficial/phing/pull/1435)
 * [PHPUnitTask] Added failure handling for risky and warning tests [\#1434](https://github.com/phingofficial/phing/pull/1434)
 * [PHPUnitTask] Added missing halton* methods. [\#1433](https://github.com/phingofficial/phing/pull/1433)
 * Added coverage-* related test setup [\#1432](https://github.com/phingofficial/phing/pull/1432)
 * Make use of PHPUnit 9 code coverage and reporting [\#1431](https://github.com/phingofficial/phing/pull/1431)
 * Make better use of PHPUnit 9 code coverage and reporting [\#1430](https://github.com/phingofficial/phing/issues/1430)
 * [PHPUnitReportTask] Fixed windows detection [\#1429](https://github.com/phingofficial/phing/pull/1429)
 * Delete unused. [\#1428](https://github.com/phingofficial/phing/pull/1428)
 * ComposerTask tests don't need Composer on the path [\#1427](https://github.com/phingofficial/phing/pull/1427)
 * ComposerTask test failing if Composer isn't on the path [\#1426](https://github.com/phingofficial/phing/issues/1426)
 * SonarConfigurationFileParser tests fail on cygwin (Windows) [\#1425](https://github.com/phingofficial/phing/pull/1425)
 * Fix ini parser must ignore ini sections [\#1421](https://github.com/phingofficial/phing/pull/1421)
 * Fixed env handling for windows [\#1419](https://github.com/phingofficial/phing/pull/1419)
 * Environment argument for ExecTask is broken for windows [\#1417](https://github.com/phingofficial/phing/issues/1417)
 * Move composer vaidation to action [\#1415](https://github.com/phingofficial/phing/pull/1415)
 * Added GITHub action workflow. [\#1414](https://github.com/phingofficial/phing/pull/1414)
 * Fixed Windows codepage setting for utf8 beta. [\#1413](https://github.com/phingofficial/phing/pull/1413)
 * Updated dependencies [\#1412](https://github.com/phingofficial/phing/pull/1412)
 * Windows & UTF-8 [\#1399](https://github.com/phingofficial/phing/issues/1399)
 * Fix Support for Nested Exec Env Tag - Fixes #1395 [\#1396](https://github.com/phingofficial/phing/pull/1396)
 * ENV SubTask Not Working as Expected [\#1395](https://github.com/phingofficial/phing/issues/1395)
 * Added new version of FtpDeloyTask [\#1394](https://github.com/phingofficial/phing/pull/1394)
 * Variable properties which could not expanded should be null. [\#1393](https://github.com/phingofficial/phing/pull/1393)
 * Error resolving proxy [\#1391](https://github.com/phingofficial/phing/issues/1391)
 * Fix visualizer bug [\#1390](https://github.com/phingofficial/phing/pull/1390)
 * [HttpRequest] Fixed verbose mode. [\#1389](https://github.com/phingofficial/phing/pull/1389)
 * [phploc] Fixed broken task for PHP >= 7.3 [\#1387](https://github.com/phingofficial/phing/pull/1387)
 * Downgraded guzzle to 6.5 [\#1386](https://github.com/phingofficial/phing/pull/1386)
 * httpget broken by guzzle update [\#1385](https://github.com/phingofficial/phing/issues/1385)
 * Could not create task/type: 'scp'. Make sure that this class has been declared using taskdef / typedef. (3.0.0-alpha4) [\#1372](https://github.com/phingofficial/phing/issues/1372)
 * VisualizerTask bug [\#1388](https://github.com/phingofficial/phing/issues/1388)
 * Reliance on PEAR packages despite being removed from PEAR itself [\#1370](https://github.com/phingofficial/phing/issues/1370)
 * [SubPhing] Fail on error should also be passed to the phing task. [\#1361](https://github.com/phingofficial/phing/pull/1361)
 * Cleanup test build script [\#1332](https://github.com/phingofficial/phing/pull/1332)
 * Added missing Target::dependsOn implementation [\#1303](https://github.com/phingofficial/phing/pull/1303)
 * Declaration of case-insensitive constants is deprecated - replace Net_FTP [\#1224](https://github.com/phingofficial/phing/issues/1224)

Jan. 29, 2021 - Phing 2.16.4
----------------------------

This patch release fixes some PHP 8.0 compatibility issues.

Jul. 4, 2020 - Phing 3.0.0 alpha 4
----------------------------------

The following issues and pull requests were closed in this release:

 * [PatternSet] Added missing test. [\#1350](https://github.com/phingofficial/phing/pull/1350)
 * Phpcstask fileset support [\#1349](https://github.com/phingofficial/phing/pull/1349)
 * Removed PhpCodeSnifferTask [\#1346](https://github.com/phingofficial/phing/pull/1346)
 * [test/build.xml] Removed adhoc tasks and use bootstrap [\#1336](https://github.com/phingofficial/phing/pull/1336)
 * Fixed condition [\#1334](https://github.com/phingofficial/phing/pull/1334)
 * Added extension points [\#1324](https://github.com/phingofficial/phing/pull/1324)
 * Added augment reference task. [\#1323](https://github.com/phingofficial/phing/pull/1323)
 * Added ClassConstants filter [\#1322](https://github.com/phingofficial/phing/pull/1322)
 * Removed ansible support in favor of docker [\#1321](https://github.com/phingofficial/phing/pull/1321)
 * Moved Zend Server Development Tools Tasks to own repo [\#1320](https://github.com/phingofficial/phing/pull/1320)
 * [PathConvert] Fixed validation on attributes. [\#1319](https://github.com/phingofficial/phing/pull/1319)
 * [FileUtils] Fixed file separator/pathSeparator as not always set. [\#1318](https://github.com/phingofficial/phing/pull/1318)
 * Fixed phpunit warnings [\#1317](https://github.com/phingofficial/phing/pull/1317)
 * [subphing] Added bulk project execution task. [\#1316](https://github.com/phingofficial/phing/pull/1316)
 * [build.xml] Fixed deprecated warning. [\#1315](https://github.com/phingofficial/phing/pull/1315)
 * [TruncateTask] Simplified new file creation. [\#1314](https://github.com/phingofficial/phing/pull/1314)
 * [AdhocTaskdefTask] Fixed is subclass of task test. [\#1313](https://github.com/phingofficial/phing/pull/1313)
 * [Target] Added location support. [\#1312](https://github.com/phingofficial/phing/pull/1312)
 * [Phing] Used finally to simplify exc handling [\#1311](https://github.com/phingofficial/phing/pull/1311)
 * [Phing] Removed not needed method [\#1310](https://github.com/phingofficial/phing/pull/1310)
 * [Phing] Removed deprecated setting of track_errors [\#1309](https://github.com/phingofficial/phing/pull/1309)
 * [Phing] Simplified os family condition [\#1308](https://github.com/phingofficial/phing/pull/1308)
 * [Phing] Removed php compat condition [\#1307](https://github.com/phingofficial/phing/pull/1307)
 * Moved JsHintTask to own repo [\#1306](https://github.com/phingofficial/phing/pull/1306)
 * [PhingTask] Fixed exception handling and condition [\#1305](https://github.com/phingofficial/phing/pull/1305)
 * Moved JsMinTask to own repo. [\#1304](https://github.com/phingofficial/phing/pull/1304)
 * [PhingTask] Fixed multi same property [\#1296](https://github.com/phingofficial/phing/pull/1296)
 * [PhingTask] Added native basedir support. [\#1295](https://github.com/phingofficial/phing/pull/1295)
 * [WIP] [PhingTask] Fixed possible infinity loop [\#1294](https://github.com/phingofficial/phing/pull/1294)
 * [ForeachTask] Cleanup code [\#1293](https://github.com/phingofficial/phing/pull/1293)
 * [PhingTask] Cleanup code. [\#1292](https://github.com/phingofficial/phing/pull/1292)
 * [PhingTask] Added output argument. [\#1291](https://github.com/phingofficial/phing/pull/1291)
 * [MonologListener] Fixed logging for warning [\#1290](https://github.com/phingofficial/phing/pull/1290)
 * [PropertyTask] reduce complexity by extract method [\#1287](https://github.com/phingofficial/phing/pull/1287)
 * Moved phpdoc task to own repository. [\#1286](https://github.com/phingofficial/phing/pull/1286)
 * [MoveTask] Added granularity support [\#1278](https://github.com/phingofficial/phing/pull/1278)
 * [TouchTask] fixed log output setting datetime [\#1277](https://github.com/phingofficial/phing/pull/1277)
 * [CopyTask] Added granularity support on LMT of src [\#1276](https://github.com/phingofficial/phing/pull/1276)
 * [FileUtils] Added granularity support [\#1275](https://github.com/phingofficial/phing/pull/1275)
 * [MoveTask] Added preservepermissions support. [\#1274](https://github.com/phingofficial/phing/pull/1274)
 * [PhingTask] Added some more general tests [\#1273](https://github.com/phingofficial/phing/pull/1273)
 * [PhingTask] Added override tests [\#1272](https://github.com/phingofficial/phing/pull/1272)
 * [PhingTask] Added ref no inheritance and path test [\#1271](https://github.com/phingofficial/phing/pull/1271)
 * [PhingTask] Added reference inheritance test [\#1270](https://github.com/phingofficial/phing/pull/1270)
 * [TruncateTask] fixed unit suffix on length/adjust [\#1269](https://github.com/phingofficial/phing/pull/1269)
 * [MoveTask] Fixed default overwrite behavior. [\#1268](https://github.com/phingofficial/phing/pull/1268)
 * Moved ssh tasks to own repo [\#1267](https://github.com/phingofficial/phing/pull/1267)
 * Moved zendcodeanalyser task to own repo [\#1266](https://github.com/phingofficial/phing/pull/1266)
 * Moved SmartyTask to own repository. [\#1265](https://github.com/phingofficial/phing/pull/1265)
 * [PhingTask] added inherit basedir tests [\#1264](https://github.com/phingofficial/phing/pull/1264)
 * [PhingTask] Added some more tests [\#1263](https://github.com/phingofficial/phing/pull/1263)
 * [PhingTask] Added test implementations [\#1262](https://github.com/phingofficial/phing/pull/1262)
 * [PhingTask] add xml test files [\#1261](https://github.com/phingofficial/phing/pull/1261)
 * [core] Removed not used assignment [\#1260](https://github.com/phingofficial/phing/pull/1260)
 * [Task] bind task to another task [\#1259](https://github.com/phingofficial/phing/pull/1259)
 * [PropertyHelper] Reduced complexity [\#1258](https://github.com/phingofficial/phing/pull/1258)
 * [Project] Added inherited properties getter. [\#1257](https://github.com/phingofficial/phing/pull/1257)
 * [TouchTask] Added mapping support. [\#1256](https://github.com/phingofficial/phing/pull/1256)
 * [ZipTask] fixed basedir [\#1255](https://github.com/phingofficial/phing/pull/1255)
 * [ExecTask] Fixed resolving env vars [\#1254](https://github.com/phingofficial/phing/pull/1254)
 * Using ExecTask with environment variables [\#1253](https://github.com/phingofficial/phing/issues/1253)
 * Moved ioncube tasks to own repo [\#1249](https://github.com/phingofficial/phing/pull/1249)
 * Moved PhkPackageTask to own repo. [\#1248](https://github.com/phingofficial/phing/pull/1248)
 * Simplify visualizer tests [\#1247](https://github.com/phingofficial/phing/pull/1247)
 * Moved FtpDeployTask to own repo [\#1246](https://github.com/phingofficial/phing/pull/1246)
 * VisualizerTask breaks test execution [\#1245](https://github.com/phingofficial/phing/issues/1245)
 * Provide --config-option switch for svn tasks [\#1244](https://github.com/phingofficial/phing/pull/1244)
 * [PhingCallTask] set target on callee [\#1243](https://github.com/phingofficial/phing/pull/1243)
 * ZipTask cannot create zip using basedir [\#1242](https://github.com/phingofficial/phing/issues/1242)
 * [PhingTask] Added full subproject handling. [\#1241](https://github.com/phingofficial/phing/pull/1241)
 * Fixed error, if error_get_last equals to null [\#1240](https://github.com/phingofficial/phing/pull/1240)
 * Added regression tests [\#1239](https://github.com/phingofficial/phing/pull/1239)
 * Added echoxml task [\#1238](https://github.com/phingofficial/phing/pull/1238)
 * Added support for creating custom attributes in the parsing phase. [\#1237](https://github.com/phingofficial/phing/pull/1237)
 * [DiagnosticsTask] Fixed composer warning. [\#1236](https://github.com/phingofficial/phing/pull/1236)
 * Moved coverage tasks to new repo [\#1230](https://github.com/phingofficial/phing/pull/1230)
 * Removed ExportPropertiesTask in favor of EchoProperties task [\#1229](https://github.com/phingofficial/phing/pull/1229)
 * Moved Liquibase Tasks to an ext repo. [\#1228](https://github.com/phingofficial/phing/pull/1228)
 * [PropertyTask] Added "required" attribute [\#1226](https://github.com/phingofficial/phing/pull/1226)
 * Added custom task/type support [\#1225](https://github.com/phingofficial/phing/pull/1225)
 * Fixed IsTrueCondition [\#1221](https://github.com/phingofficial/phing/pull/1221)
 * [PropertyTask] Added type hints [\#1218](https://github.com/phingofficial/phing/pull/1218)
 * [EchoTask] Fixed type handling. [\#1217](https://github.com/phingofficial/phing/pull/1217)
 * Removed memory limit from travis ini and some refactor [\#1216](https://github.com/phingofficial/phing/pull/1216)
 * Added posix permission selector [\#1209](https://github.com/phingofficial/phing/pull/1209)
 * Added multi line description support, … [\#1208](https://github.com/phingofficial/phing/pull/1208)
 * SassTask mangles the CLI command depending on attribute order [\#1206](https://github.com/phingofficial/phing/issues/1206)
 * Monolog listener [\#1204](https://github.com/phingofficial/phing/pull/1204)
 * Value "0" is impossible [\#1201](https://github.com/phingofficial/phing/issues/1201)
 * Incorrect type cast string-boolean [\#1200](https://github.com/phingofficial/phing/issues/1200)
 * Updated dependencies [\#1195](https://github.com/phingofficial/phing/pull/1195)
 * [WIP] Symfony 5 compat [\#1194](https://github.com/phingofficial/phing/pull/1194)
 * replace ignore-checks in tests [\#1193](https://github.com/phingofficial/phing/pull/1193)
 * replace @expectedException* anotation [\#1191](https://github.com/phingofficial/phing/pull/1191)
 * [FileList] Fixed iterator [\#1190](https://github.com/phingofficial/phing/pull/1190)
 * Removed unused lines of code. [\#1189](https://github.com/phingofficial/phing/pull/1189)
 * fix coding style for test files [\#1188](https://github.com/phingofficial/phing/pull/1188)
 * Allow symfony/* ^5.0 [\#1185](https://github.com/phingofficial/phing/issues/1185)
 * Fixed indention [\#1183](https://github.com/phingofficial/phing/pull/1183)
 * Move from PhingFile to SplFileObject - part 1 [\#1178](https://github.com/phingofficial/phing/pull/1178)
 * Fixed not called Phing::shutdown() [\#1177](https://github.com/phingofficial/phing/pull/1177)
 * Parameter unittests [\#1176](https://github.com/phingofficial/phing/pull/1176)
 * Update ComposerTask code & documentation [\#1175](https://github.com/phingofficial/phing/pull/1175)
 * fix coding style issues [\#1174](https://github.com/phingofficial/phing/pull/1174)
 * Added PrefixLines test [\#1168](https://github.com/phingofficial/phing/pull/1168)
 * Added SilentLoggerTest [\#1167](https://github.com/phingofficial/phing/pull/1167)
 * Create TimestampedLoggerTest [\#1166](https://github.com/phingofficial/phing/pull/1166)
 * Added test for StatisticsListener [\#1165](https://github.com/phingofficial/phing/pull/1165)
 * [DefaultLogger] added unit test for buildFinished [\#1164](https://github.com/phingofficial/phing/pull/1164)
 * CompserTask documentation [\#1163](https://github.com/phingofficial/phing/issues/1163)
 * PSR12 and Object Calisthenics [\#1161](https://github.com/phingofficial/phing/pull/1161)
 * get_magic_quotes_runtime() deprecated in 7.4 - replace HTTP_Request2 [\#1160](https://github.com/phingofficial/phing/issues/1160)
 * Added SleepTaskTest [\#1153](https://github.com/phingofficial/phing/pull/1153)
 * Fixed PSR12 related errors by phpcbf [\#1152](https://github.com/phingofficial/phing/pull/1152)
 * Add unit test for Description addText method [\#1151](https://github.com/phingofficial/phing/pull/1151)
 * Added bootstrap to scrutinizer config [\#1150](https://github.com/phingofficial/phing/pull/1150)
 * [PhingTest] Added test case for printUsage [\#1149](https://github.com/phingofficial/phing/pull/1149)
 * Fixed notice in JsonLogger. [\#1148](https://github.com/phingofficial/phing/pull/1148)
 * [DataTypeTest] Added missing license and property [\#1147](https://github.com/phingofficial/phing/pull/1147)
 * Datatype unit-tests [\#1146](https://github.com/phingofficial/phing/pull/1146)
 * [StatisticsListener] Fixed PHP Error [\#1145](https://github.com/phingofficial/phing/pull/1145)
 * The variable '$php_errormsg' is deprecated since PHP 7.2; Using error_get_last() instead [\#1144](https://github.com/phingofficial/phing/pull/1144)
 * Rename __import method [\#1143](https://github.com/phingofficial/phing/pull/1143)
 * StringReader should be an InputStreamReader [\#1141](https://github.com/phingofficial/phing/pull/1141)
 * PDOSQLExecTask constructor error [\#1138](https://github.com/phingofficial/phing/issues/1138)
 * update coding style [\#1137](https://github.com/phingofficial/phing/pull/1137)
 * add Build-Matrix [\#1136](https://github.com/phingofficial/phing/pull/1136)
 * FileHashTask should always generate a file. [\#1135](https://github.com/phingofficial/phing/pull/1135)
 * Added loglevel attribute to the phpcs task. [\#1134](https://github.com/phingofficial/phing/pull/1134)
 * Removed duplicated code. [\#1133](https://github.com/phingofficial/phing/pull/1133)
 * update dependencies [\#1132](https://github.com/phingofficial/phing/pull/1132)
 * Added ext-intl to appveyor.yml [\#1131](https://github.com/phingofficial/phing/pull/1131)
 * add editorconfig, update gitattributes [\#1130](https://github.com/phingofficial/phing/pull/1130)
 * [WIP] DirectoryScanner and AbstractFileSet improvements. [\#1034](https://github.com/phingofficial/phing/pull/1034)
 * Auto-discover custom tasks when installed through Composer [\#654](https://github.com/phingofficial/phing/issues/654)
 * MkdirTask behaves the same as "mkdir" Linux command and respects POSIX ACL [\#591](https://github.com/phingofficial/phing/pull/591)

Feb. 3, 2020 - Phing 2.16.3
---------------------------

This patch release fixes additional PHP 7.4 deprecation issues.

Jan. 3, 2020 - Phing 2.16.2
---------------------------

This patch release fixes the following issue:

* PHP-7.4: PHP Deprecated: Array and string offset access syntax with curly braces [\#1210](https://github.com/phingofficial/phing/issues/1210)
* Add symfony/yaml ^2.8 to restore PHP 5.4 compatibility [\#919](https://github.com/phingofficial/phing/issues/919)

Sep. 13, 2019 - Phing 3.0.0 alpha 3
-----------------------------------

The following issues and pull requests were closed in this release:

 * Fix some PHP 7.4 specific deprecations. [\#1127](https://github.com/phingofficial/phing/pull/1127)
 * Bump scssphp/scssphp from 1.0.2 to 1.0.3 [\#1126](https://github.com/phingofficial/phing/pull/1126)
 * Bump aws/aws-sdk-php from 3.108.2 to 3.110.7 [\#1125](https://github.com/phingofficial/phing/pull/1125)
 * Bump phpunit/phpunit from 7.5.14 to 7.5.15 [\#1124](https://github.com/phingofficial/phing/pull/1124)
 * Code cleanup [\#1122](https://github.com/phingofficial/phing/pull/1122)
 * database condition [\#1121](https://github.com/phingofficial/phing/pull/1121)
 * Added verbose log to mkdir if dir exists already. [\#1120](https://github.com/phingofficial/phing/pull/1120)
 * Get rid of useless code in PhingFile [\#1119](https://github.com/phingofficial/phing/pull/1119)
 * Reduced copy paste [\#1118](https://github.com/phingofficial/phing/pull/1118)
 * Removed redundant else branch. [\#1117](https://github.com/phingofficial/phing/pull/1117)
 * Fixed some inspections [\#1116](https://github.com/phingofficial/phing/pull/1116)
 * Fixed low deps issue [\#1115](https://github.com/phingofficial/phing/pull/1115)
 * Added circular reference check. [\#1114](https://github.com/phingofficial/phing/pull/1114)
 * Test suite fails for travis on php 7.1 with low deps [\#1113](https://github.com/phingofficial/phing/issues/1113)
 * Fixed some more inspections [\#1111](https://github.com/phingofficial/phing/pull/1111)
 * Fixed some more ci issues. [\#1110](https://github.com/phingofficial/phing/pull/1110)
 * Fixed scrutinizer issue [\#1109](https://github.com/phingofficial/phing/pull/1109)
 * IntrospectionHelper should not convert to bool, if a typehinted string was found. [\#1108](https://github.com/phingofficial/phing/pull/1108)
 * Updated scrutinizer config [\#1107](https://github.com/phingofficial/phing/pull/1107)
 * Only send coverage report if not phpcs build [\#1106](https://github.com/phingofficial/phing/pull/1106)
 * Added iterator support for FileList [\#1105](https://github.com/phingofficial/phing/pull/1105)
 * Added reference check for FileSet::getIterator() [\#1104](https://github.com/phingofficial/phing/pull/1104)
 * foreach with filelist causes fatal error [\#1103](https://github.com/phingofficial/phing/issues/1103)
 * PSR-12 [\#1097](https://github.com/phingofficial/phing/pull/1097)
 * [phpcs] phpcs 3 compatible task [\#1096](https://github.com/phingofficial/phing/pull/1096)
 * Update obsolete phpstan --errorFormat flag with correct one [\#1095](https://github.com/phingofficial/phing/pull/1095)
 * istrue treats undefined property as "true" [\#1093](https://github.com/phingofficial/phing/issues/1093)
 * PHPStanTask with Fileset support [\#1091](https://github.com/phingofficial/phing/pull/1091)
 * Reduced code [\#1090](https://github.com/phingofficial/phing/pull/1090)
 * [HttpCondition] Removed deprecated constant php 7.3 compat [\#1089](https://github.com/phingofficial/phing/pull/1089)
 * Update docker instructions [\#1087](https://github.com/phingofficial/phing/pull/1087)
 * Feature/visualizer theming [\#1084](https://github.com/phingofficial/phing/pull/1084)
 * Error while using AutoloaderTask [\#1080](https://github.com/phingofficial/phing/issues/1080)
 * [StopWatch] Fixed visibility of action methods. [\#1079](https://github.com/phingofficial/phing/pull/1079)
 * Used getDataTypeName instead of legacy code [\#1073](https://github.com/phingofficial/phing/pull/1073)
 * Added missing license headers. [\#1072](https://github.com/phingofficial/phing/pull/1072)
 * Removed deprecated scpsend alias [\#1071](https://github.com/phingofficial/phing/pull/1071)
 * Removed not used test file. [\#1070](https://github.com/phingofficial/phing/pull/1070)
 * [ApplyTask] Fixed wrong condition [\#1069](https://github.com/phingofficial/phing/pull/1069)
 * PHPUnit removed hack [\#1061](https://github.com/phingofficial/phing/pull/1061)
 * Removed PHPUnit\Util\Log\JUnit::setWriteDocument() [\#1060](https://github.com/phingofficial/phing/pull/1060)
 * Made some more args optional [\#1059](https://github.com/phingofficial/phing/pull/1059)
 * Made some args optional. [\#1058](https://github.com/phingofficial/phing/pull/1058)
 * Removed unused method [\#1056](https://github.com/phingofficial/phing/pull/1056)
 * fieldsets not supported by phpstan task [\#1055](https://github.com/phingofficial/phing/issues/1055)
 * Dependencies missing in PHAR [\#1053](https://github.com/phingofficial/phing/issues/1053)
 * Reduced code [\#1050](https://github.com/phingofficial/phing/pull/1050)
 * Removed duplicate and unused method [\#1049](https://github.com/phingofficial/phing/pull/1049)
 * Added StatisticsListener to the travis builds [\#1048](https://github.com/phingofficial/phing/pull/1048)
 * Reduced duplicate code [\#1047](https://github.com/phingofficial/phing/pull/1047)
 * Added missing precondition checks for references [\#1045](https://github.com/phingofficial/phing/pull/1045)
 * Fixed DirectoryScanner - wrong method call [\#1044](https://github.com/phingofficial/phing/pull/1044)
 * Fixed line ending issue in SuffixLines [\#1043](https://github.com/phingofficial/phing/pull/1043)
 * Fixed relaxng validation errors [\#1042](https://github.com/phingofficial/phing/pull/1042)
 * SuffixLines filter does not preserve line endings [\#1041](https://github.com/phingofficial/phing/issues/1041)
 * Added event debug logs. [\#1040](https://github.com/phingofficial/phing/pull/1040)
 * Added support for object::__toString inside EventObject::__toString [\#1039](https://github.com/phingofficial/phing/pull/1039)
 * Added version upperbound to pear/http_request2 [\#1038](https://github.com/phingofficial/phing/pull/1038)
 * LineContains uses readLine [\#1033](https://github.com/phingofficial/phing/pull/1033)
 * Replaced while...each loops with foreach. [\#1032](https://github.com/phingofficial/phing/pull/1032)
 * Bug when using <linecontains> filter on large files [\#1030](https://github.com/phingofficial/phing/issues/1030)
 * Improved debug log - ref to string if possible [\#1029](https://github.com/phingofficial/phing/pull/1029)
 * Added test cases. [\#1028](https://github.com/phingofficial/phing/pull/1028)
 * Fixed single test execution of phpunit tests. [\#1027](https://github.com/phingofficial/phing/pull/1027)
 * Fixed phing test execution under PHPUnit 8 [\#1024](https://github.com/phingofficial/phing/pull/1024)
 * PatchTask extensions [\#1023](https://github.com/phingofficial/phing/pull/1023)
 * Feature/visualizer task [\#1019](https://github.com/phingofficial/phing/pull/1019)

Jan. 4, 2019 - Phing 3.0.0 alpha 2
----------------------------------

The following issues and pull requests were closed in this release:

 * No need for verbose log on ref change for UE [\#1007](https://github.com/phingofficial/phing/pull/1007)
 * Removed include_once [\#1006](https://github.com/phingofficial/phing/pull/1006)
 * Opened IoncubeEncoderTask to all php versions [\#1005](https://github.com/phingofficial/phing/pull/1005)
 * Added DisableInputHandler [\#1004](https://github.com/phingofficial/phing/pull/1004)
 * Feature request: Disable Input [\#1003](https://github.com/phingofficial/phing/issues/1003)
 * Third $parentDir param should be optional [\#1002](https://github.com/phingofficial/phing/pull/1002)
 * Extended tstamp task. [\#995](https://github.com/phingofficial/phing/pull/995)
 * Added test for basename task. [\#994](https://github.com/phingofficial/phing/pull/994)
 * Removed obsolete windows test file [\#993](https://github.com/phingofficial/phing/pull/993)
 * Skipped git task tests on windows [\#992](https://github.com/phingofficial/phing/pull/992)
 * StopwatchTask should use DispatchTask [\#991](https://github.com/phingofficial/phing/pull/991)
 * Use dedicated PHPUnit assertions for better error messages [\#990](https://github.com/phingofficial/phing/pull/990)
 * Refactor foreach loop into in_array call [\#989](https://github.com/phingofficial/phing/pull/989)
 * Appveyor should not update composer deps [\#987](https://github.com/phingofficial/phing/pull/987)
 * Added exception message to verbose output. [\#986](https://github.com/phingofficial/phing/pull/986)
 * Fix PropertyCopy documentation [\#985](https://github.com/phingofficial/phing/pull/985)
 * Fix coding standards issues and docblocks. [\#982](https://github.com/phingofficial/phing/pull/982)
 * Make PHPStan task generate error messages and allow skipping see #980 [\#981](https://github.com/phingofficial/phing/pull/981)
 * PHPStan Task does not fail during errors [\#980](https://github.com/phingofficial/phing/issues/980)
 * The introduction seemed a bit dated, so updated it a bit.  Also added some minor punctuation fixes. [\#979](https://github.com/phingofficial/phing/pull/979)
 * Added Svn Revert Task [\#977](https://github.com/phingofficial/phing/pull/977)
 * Fixed file comments for better API generation [\#976](https://github.com/phingofficial/phing/pull/976)
 * Removed outdated todo [\#975](https://github.com/phingofficial/phing/pull/975)
 * Updated appveyor config [\#974](https://github.com/phingofficial/phing/pull/974)
 * Added URLEncodeTask. [\#973](https://github.com/phingofficial/phing/pull/973)
 * Avoid calling get_class on null in UnknownElement. [\#972](https://github.com/phingofficial/phing/pull/972)
 * Added preserve duplicates to PathConvert [\#969](https://github.com/phingofficial/phing/pull/969)
 * Fixed null pointer exception [\#968](https://github.com/phingofficial/phing/pull/968)
 * Add verbosity to VersionTask [\#967](https://github.com/phingofficial/phing/pull/967)
 * Added index to foreach task [\#963](https://github.com/phingofficial/phing/pull/963)
 * Added PHPUnit 7 support. [\#962](https://github.com/phingofficial/phing/pull/962)
 * Added silent flag to symfony console task [\#961](https://github.com/phingofficial/phing/pull/961)
 * SymfonyConsole - ProgressBar output incorrect [\#960](https://github.com/phingofficial/phing/issues/960)
 * VersionTask can manage 'v' prefix [\#955](https://github.com/phingofficial/phing/pull/955)
 * Compatability with phpunit7? [\#952](https://github.com/phingofficial/phing/issues/952)
 * #946: Trim outputProperty value of GitLogTask. [\#947](https://github.com/phingofficial/phing/pull/947)
 * Fix for archive task [\#945](https://github.com/phingofficial/phing/pull/945)
 * Missing ${file.separator} ? [\#943](https://github.com/phingofficial/phing/issues/943)
 * Cleanup of #735 - part 4 [\#940](https://github.com/phingofficial/phing/pull/940)
 * Cleanup of #735 - part 3 [\#939](https://github.com/phingofficial/phing/pull/939)
 * Cleanup of #735 - part 2 [\#938](https://github.com/phingofficial/phing/pull/938)
 * Fixed DefaultExcludes by removing an old hhvm fix [\#937](https://github.com/phingofficial/phing/pull/937)
 * Expanding a Property Reference with ${toString:} [\#936](https://github.com/phingofficial/phing/pull/936)
 * Fixed test execution. [\#935](https://github.com/phingofficial/phing/pull/935)
 * Added AnsiColorLogger and SilentLogger to the docs [\#932](https://github.com/phingofficial/phing/pull/932)
 * Added missing requirements for #826 [\#931](https://github.com/phingofficial/phing/pull/931)
 * Added file attribute of fileset to doc and grammar [\#927](https://github.com/phingofficial/phing/pull/927)
 * Added nested params to PhpEvalTask [\#926](https://github.com/phingofficial/phing/pull/926)
 * Mapper support for PathConvert task. [\#925](https://github.com/phingofficial/phing/pull/925)
 * Added blockfor task to grammar [\#924](https://github.com/phingofficial/phing/pull/924)
 * Added project instance and location to targets [\#923](https://github.com/phingofficial/phing/pull/923)
 * Small additions to the os condition [\#922](https://github.com/phingofficial/phing/pull/922)
 * Fixed verbose logging of exception traces. [\#921](https://github.com/phingofficial/phing/pull/921)
 * 'notify-send' is not recognized as an internal or external command [\#915](https://github.com/phingofficial/phing/issues/915)
 * Consistent usage of to string [\#913](https://github.com/phingofficial/phing/pull/913)
 * Made ProjectConfigurator::__construct private [\#912](https://github.com/phingofficial/phing/pull/912)
 * Added missing strict attrib to grammar [\#911](https://github.com/phingofficial/phing/pull/911)
 * Added missing logskipped attrib for targets in grammar [\#910](https://github.com/phingofficial/phing/pull/910)
 * PHPStan task [\#908](https://github.com/phingofficial/phing/pull/908)
 * Added html attribute to XsltTask [\#907](https://github.com/phingofficial/phing/pull/907)
 * Be less restrictive on TaskContainer::addTask(Task) [\#906](https://github.com/phingofficial/phing/pull/906)
 * Take care of PHP return types in IntrospectionHelper [\#905](https://github.com/phingofficial/phing/pull/905)
 * Fixes #560 [\#904](https://github.com/phingofficial/phing/pull/904)
 * Made XML based property files loadable. [\#903](https://github.com/phingofficial/phing/pull/903)
 * Fixed #887 [\#902](https://github.com/phingofficial/phing/pull/902)
 * Removed obsolete php version check [\#901](https://github.com/phingofficial/phing/pull/901)
 * Fixed condition of child nodes at prefix building in XmlPropertyTask [\#900](https://github.com/phingofficial/phing/pull/900)
 * Fixed nested condition test in FailTask [\#899](https://github.com/phingofficial/phing/pull/899)
 * Fixed PhingFile::createNewFile if parent is null [\#898](https://github.com/phingofficial/phing/pull/898)
 * Fixed isBoolean check. [\#897](https://github.com/phingofficial/phing/pull/897)
 * Update Phing.php [\#896](https://github.com/phingofficial/phing/pull/896)
 * Fixed undefined constant. [\#895](https://github.com/phingofficial/phing/pull/895)
 * Refactors SassTask [\#892](https://github.com/phingofficial/phing/pull/892)
 * Generated .phar is a bit big [\#891](https://github.com/phingofficial/phing/issues/891)
 * Fix PHP CodeSniffer cache write to directory [\#890](https://github.com/phingofficial/phing/pull/890)
 * Adds some SassTask tests [\#889](https://github.com/phingofficial/phing/pull/889)
 * Failing test ForeachTaskTest::testLogMessageWithFileset [\#887](https://github.com/phingofficial/phing/issues/887)
 * Removed `fallback` part of the `PropertyTask` documentation [\#885](https://github.com/phingofficial/phing/pull/885)
 * Cleanup of #735 - part 1 [\#878](https://github.com/phingofficial/phing/pull/878)
 * Enable HttpRequestTask to validate response codes [\#824](https://github.com/phingofficial/phing/issues/824)
 * SVN Revert task [\#805](https://github.com/phingofficial/phing/issues/805)
 * [WIP] Small improvement on comparing files. [\#785](https://github.com/phingofficial/phing/pull/785)
 * [WIP] Fixed whitespace issue on argument escaping. [\#735](https://github.com/phingofficial/phing/pull/735)
 * Unwanted spaces in attribute with forced escape in ExecTask [\#637](https://github.com/phingofficial/phing/issues/637)
 * MkdirTask behaves the same as "mkdir" Linux command and respects POSIX ACL [\#591](https://github.com/phingofficial/phing/pull/591)
 * Include (most used) dependencies in phar [\#566](https://github.com/phingofficial/phing/issues/566) (original Trac issue ID 1113)

Mar. 23, 2018 - Phing 3.0.0 alpha 1
-----------------------------------

The following issues were closed in this release:

 * fixed typos in error messages [\#888](https://github.com/phingofficial/phing/issues/888)
 * Refactor SassTask tests [\#882](https://github.com/phingofficial/phing/issues/882)
 * The is_executable check in the Which method when run on Windows is unnecessary. [\#880](https://github.com/phingofficial/phing/issues/880)
 * Fixed #712 [\#879](https://github.com/phingofficial/phing/issues/879)
 * Added missing method DataType::getDataTypeName() [\#864](https://github.com/phingofficial/phing/issues/864)
 * Removed unused methods in StringHelper [\#863](https://github.com/phingofficial/phing/issues/863)
 * Fixed ConsoleInputHandler for symfony 4 [\#862](https://github.com/phingofficial/phing/issues/862)
 * Fixed regression test 309 for win [\#860](https://github.com/phingofficial/phing/issues/860)
 * Fixed FileUtils::contentEquals [\#859](https://github.com/phingofficial/phing/issues/859)
 * ConsoleInputHandler isn't Symfony 4 compatible [\#858](https://github.com/phingofficial/phing/issues/858)
 * Added multiple property file inclusion. [\#856](https://github.com/phingofficial/phing/issues/856)
 * Fixed wrong init value [\#855](https://github.com/phingofficial/phing/issues/855)
 * Fixed FatalError in ZendGuardFileSet [\#854](https://github.com/phingofficial/phing/issues/854)
 * Optimized api build file [\#852](https://github.com/phingofficial/phing/issues/852)
 * Fixed grammar for phpdoc2 task. [\#851](https://github.com/phingofficial/phing/issues/851)
 * Removed more include statements [\#850](https://github.com/phingofficial/phing/issues/850)
 * Removed includes/requires from test sources. [\#849](https://github.com/phingofficial/phing/issues/849)
 * Removed unused ident [\#846](https://github.com/phingofficial/phing/issues/846)
 * Added SvnProp* tasks [\#845](https://github.com/phingofficial/phing/issues/845)
 * Updated supported php version [\#844](https://github.com/phingofficial/phing/issues/844)
 * Added ClasspathAware trait. [\#843](https://github.com/phingofficial/phing/issues/843)
 * Get rid of FunctionParam class. [\#842](https://github.com/phingofficial/phing/issues/842)
 * Added selectors to the grammar file. [\#841](https://github.com/phingofficial/phing/issues/841)
 * Removed hhvm build from travis - added php nightly [\#839](https://github.com/phingofficial/phing/issues/839)
 * Removed unused methods. [\#838](https://github.com/phingofficial/phing/issues/838)
 * Fixed method call on duplicated targets. [\#837](https://github.com/phingofficial/phing/issues/837)
 * Removed includes for phing own classes [\#836](https://github.com/phingofficial/phing/issues/836)
 * Removed IterableFileSet [\#835](https://github.com/phingofficial/phing/issues/835)
 * Removed settings of deprecated ini options [\#834](https://github.com/phingofficial/phing/issues/834)
 * Simplified Character::isLetter() [\#833](https://github.com/phingofficial/phing/issues/833)
 * Made DateSelector::setMillis() public [\#832](https://github.com/phingofficial/phing/issues/832)
 * Improved error/exception reporting in Task::perform() [\#831](https://github.com/phingofficial/phing/issues/831)
 * Added public setter/getter to reference object. [\#830](https://github.com/phingofficial/phing/issues/830)
 * Target attrib of PhingTask must not be empty. [\#827](https://github.com/phingofficial/phing/issues/827)
 * Included Listener/Logger chapter in master.xml [\#822](https://github.com/phingofficial/phing/issues/822)
 * Updated documentation - FileSyncTask [\#820](https://github.com/phingofficial/phing/issues/820)
 * Fixed call to a private member var. [\#819](https://github.com/phingofficial/phing/issues/819)
 * Fixed exclude/include groups for phpunit 6. [\#818](https://github.com/phingofficial/phing/issues/818)
 * Git branch [\#817](https://github.com/phingofficial/phing/issues/817)
 * GitBranchTask failes with git >= 2.15.0 [\#816](https://github.com/phingofficial/phing/issues/816)
 * Fixed composer install issue [\#815](https://github.com/phingofficial/phing/issues/815)
 * Bump minimum PHP version to 7.0+ [\#813](https://github.com/phingofficial/phing/issues/813)
 * PharPackageTask wrong format of path in webstub and/or clistub when building on Windows [\#809](https://github.com/phingofficial/phing/issues/809)
 * Cannot make work PHPUnit 6 [\#802](https://github.com/phingofficial/phing/issues/802)
 * Can't install dev-master version using Composer [\#799](https://github.com/phingofficial/phing/issues/799)
 * Fixed generation of html reportfiles. [\#798](https://github.com/phingofficial/phing/issues/798)
 * Init feature [\#796](https://github.com/phingofficial/phing/issues/796)
 * Added type aware traits. [\#783](https://github.com/phingofficial/phing/issues/783)
 * Added regex attrib to the filename selector. [\#782](https://github.com/phingofficial/phing/issues/782)
 * Added casesensitive and handledirsep attribs to the regexp mapper. [\#781](https://github.com/phingofficial/phing/issues/781)
 * Added casesensitive and handledirsep attribs to the glob mapper. [\#780](https://github.com/phingofficial/phing/issues/780)
 * Added multline attribute to containsregexp selector. [\#779](https://github.com/phingofficial/phing/issues/779)
 * Added negate, regexp, casesensitive attribs to linecontainsregexp filter [\#778](https://github.com/phingofficial/phing/issues/778)
 * Added negate attribute to the `linecontains` filter. [\#777](https://github.com/phingofficial/phing/issues/777)
 * Fixed log method - HttpGetTask. [\#771](https://github.com/phingofficial/phing/issues/771)
 * Added stopwatch name to log output. [\#767](https://github.com/phingofficial/phing/issues/767)
 * feature request: stopwatch should show name as well  [\#765](https://github.com/phingofficial/phing/issues/765)
 * stopwatch includes autoloader [\#764](https://github.com/phingofficial/phing/issues/764)
 * Fix: php.ini variable evaluation and "Notice: A non well formed numeric value encountered" [\#761](https://github.com/phingofficial/phing/issues/761)
 * Added ability logging exceptions. [\#760](https://github.com/phingofficial/phing/issues/760)
 * Added location setting to all task defined. [\#759](https://github.com/phingofficial/phing/issues/759)
 * Added DependSet task. [\#757](https://github.com/phingofficial/phing/issues/757)
 * Added FileList support to the TouchTask [\#756](https://github.com/phingofficial/phing/issues/756)
 * Added osfamily attribute to ExecTask [\#755](https://github.com/phingofficial/phing/issues/755)
 * Fixed usage of filelist if PathConvert uses a reference. [\#754](https://github.com/phingofficial/phing/issues/754)
 * Superseded #302 Remove S3 PEAR dependency [\#748](https://github.com/phingofficial/phing/issues/748)
 * Added relentless task. [\#746](https://github.com/phingofficial/phing/issues/746)
 * StatisticsListener [\#744](https://github.com/phingofficial/phing/issues/744)
 * Default exclude task [\#740](https://github.com/phingofficial/phing/issues/740)
 * Fixed PropertyConditions behavior. [\#739](https://github.com/phingofficial/phing/issues/739)
 * Fixed deprecated function calls. [\#737](https://github.com/phingofficial/phing/issues/737)
 * SCA with Php Inspections (EA Extended) [\#731](https://github.com/phingofficial/phing/issues/731)
 * Added PHPLoc ^4 support. [\#729](https://github.com/phingofficial/phing/issues/729)
 * PHPLoc Task: Wrong class name in CSV Formatter [\#725](https://github.com/phingofficial/phing/issues/725)
 * PHPLoc task Wrong class name for XML Logger class [\#724](https://github.com/phingofficial/phing/issues/724)
 * HttpRequestTask doesn't support POST application/json [\#715](https://github.com/phingofficial/phing/issues/715)
 * SassTask: Consider removing/embeding the dependency on Pear::System [\#710](https://github.com/phingofficial/phing/issues/710)
 * Parallel Task: Call to a member function push() on null in ... Manager.php:237 [\#706](https://github.com/phingofficial/phing/issues/706)
 * Dynamic path for composer task [\#701](https://github.com/phingofficial/phing/issues/701)
 * patchTask not shell escaping file paths [\#693](https://github.com/phingofficial/phing/issues/693)
 * Relative Symlinks [\#684](https://github.com/phingofficial/phing/issues/684)
 * NullPointerException when phploc is used without a formatter [\#683](https://github.com/phingofficial/phing/issues/683)
 * Always interpret basedir as relative to project's root [\#668](https://github.com/phingofficial/phing/issues/668)
 * phpunit task is not compatible with PHPUnit 6.0 [\#659](https://github.com/phingofficial/phing/issues/659)
 * symfony/yaml dependency improvemnt [\#658](https://github.com/phingofficial/phing/issues/658)
 * Deprecate the PEAR channel [\#657](https://github.com/phingofficial/phing/issues/657)
 * Making phing compatible with phive (https://phar.io) [\#633](https://github.com/phingofficial/phing/issues/633)
 * Phing Strict Build Mode [\#626](https://github.com/phingofficial/phing/issues/626)
 * Adding 0 and 1 strings as true and false values in StringHelper. [\#590](https://github.com/phingofficial/phing/issues/590)
 * PHPUnitReportTask fails with XSLTProcessor::importStylesheet() unable to read phar:/usr/local/bin/phing/etc/str.replace.function.xsl [\#584](https://github.com/phingofficial/phing/issues/584) (original Trac issue ID 1240)
 * Unit test for various Git and SVN related tasks fails if locale is not 'en' or 'C' [\#577](https://github.com/phingofficial/phing/issues/577) (original Trac issue ID 1213)
 * Phingcall should have the options returnProperty [\#576](https://github.com/phingofficial/phing/issues/576) (original Trac issue ID 1209)
 * add task for git archive or git checkout-index [\#573](https://github.com/phingofficial/phing/issues/573) (original Trac issue ID 1182)
 * Error overwriting symlinks on copy or move [\#562](https://github.com/phingofficial/phing/issues/562) (original Trac issue ID 1096)
 * Support <dirset> in chmod, chown, delete, echo, copy, foreach and move tasks [\#559](https://github.com/phingofficial/phing/issues/559) (original Trac issue ID 1026)
 * ComposerTask when composer is installed in the system [\#558](https://github.com/phingofficial/phing/issues/558) (original Trac issue ID 1008)
 * phing should get a strict mode [\#554](https://github.com/phingofficial/phing/issues/554) (original Trac issue ID 918)
 * Add 'hide input' attribute to InputTask [\#553](https://github.com/phingofficial/phing/issues/553) (original Trac issue ID 885)
 * Find build.xml file in parent directory tree [\#551](https://github.com/phingofficial/phing/issues/551) (original Trac issue ID 864)
 * includePath using project.basedir is failing under certain conditions [\#537](https://github.com/phingofficial/phing/issues/537) (original Trac issue ID 586)
 * Properties not being set on subsequent sets. [\#535](https://github.com/phingofficial/phing/issues/535) (original Trac issue ID 511)
 * Build Progress Bar [\#532](https://github.com/phingofficial/phing/issues/532) (original Trac issue ID 305)
 * Document that in a FileSet include/exclude "foo/" means "foo/**" [\#367](https://github.com/phingofficial/phing/issues/367)
 * Make basedir property (including its default value) a path relative to the buildfile [\#358](https://github.com/phingofficial/phing/issues/358)
 * Remove S3 PEAR dependency [\#302](https://github.com/phingofficial/phing/issues/302)
 * Consider the strings "1" and "0" to be true and false, respectively. [\#261](https://github.com/phingofficial/phing/issues/261)
 * Phing Strict Build Mode [\#159](https://github.com/phingofficial/phing/issues/159)

The following pull requests were merged in this release:

 * fixed typos in error messages [\#888](https://github.com/phingofficial/phing/pulls/888)
 * Refactor SassTask tests [\#882](https://github.com/phingofficial/phing/pulls/882)
 * The is_executable check in the Which method when run on Windows is unnecessary. [\#880](https://github.com/phingofficial/phing/pulls/880)
 * Fixed #712 [\#879](https://github.com/phingofficial/phing/pulls/879)
 * Added missing method DataType::getDataTypeName() [\#864](https://github.com/phingofficial/phing/pulls/864)
 * Removed unused methods in StringHelper [\#863](https://github.com/phingofficial/phing/pulls/863)
 * Fixed ConsoleInputHandler for symfony 4 [\#862](https://github.com/phingofficial/phing/pulls/862)
 * Fixed regression test 309 for win [\#860](https://github.com/phingofficial/phing/pulls/860)
 * Fixed FileUtils::contentEquals [\#859](https://github.com/phingofficial/phing/pulls/859)
 * Added multiple property file inclusion. [\#856](https://github.com/phingofficial/phing/pulls/856)
 * Fixed wrong init value [\#855](https://github.com/phingofficial/phing/pulls/855)
 * Fixed FatalError in ZendGuardFileSet [\#854](https://github.com/phingofficial/phing/pulls/854)
 * Optimized api build file [\#852](https://github.com/phingofficial/phing/pulls/852)
 * Fixed grammar for phpdoc2 task. [\#851](https://github.com/phingofficial/phing/pulls/851)
 * Removed more include statements [\#850](https://github.com/phingofficial/phing/pulls/850)
 * Removed includes/requires from test sources. [\#849](https://github.com/phingofficial/phing/pulls/849)
 * Removed unused ident [\#846](https://github.com/phingofficial/phing/pulls/846)
 * Added SvnProp* tasks [\#845](https://github.com/phingofficial/phing/pulls/845)
 * Updated supported php version [\#844](https://github.com/phingofficial/phing/pulls/844)
 * Added ClasspathAware trait. [\#843](https://github.com/phingofficial/phing/pulls/843)
 * Get rid of FunctionParam class. [\#842](https://github.com/phingofficial/phing/pulls/842)
 * Added selectors to the grammar file. [\#841](https://github.com/phingofficial/phing/pulls/841)
 * Removed hhvm build from travis - added php nightly [\#839](https://github.com/phingofficial/phing/pulls/839)
 * Removed unused methods. [\#838](https://github.com/phingofficial/phing/pulls/838)
 * Fixed method call on duplicated targets. [\#837](https://github.com/phingofficial/phing/pulls/837)
 * Removed includes for phing own classes [\#836](https://github.com/phingofficial/phing/pulls/836)
 * Removed IterableFileSet [\#835](https://github.com/phingofficial/phing/pulls/835)
 * Removed settings of deprecated ini options [\#834](https://github.com/phingofficial/phing/pulls/834)
 * Simplified Character::isLetter() [\#833](https://github.com/phingofficial/phing/pulls/833)
 * Made DateSelector::setMillis() public [\#832](https://github.com/phingofficial/phing/pulls/832)
 * Improved error/exception reporting in Task::perform() [\#831](https://github.com/phingofficial/phing/pulls/831)
 * Added public setter/getter to reference object. [\#830](https://github.com/phingofficial/phing/pulls/830)
 * Target attrib of PhingTask must not be empty. [\#827](https://github.com/phingofficial/phing/pulls/827)
 * Included Listener/Logger chapter in master.xml [\#822](https://github.com/phingofficial/phing/pulls/822)
 * Updated documentation - FileSyncTask [\#820](https://github.com/phingofficial/phing/pulls/820)
 * Fixed call to a private member var. [\#819](https://github.com/phingofficial/phing/pulls/819)
 * Fixed exclude/include groups for phpunit 6. [\#818](https://github.com/phingofficial/phing/pulls/818)
 * Git branch [\#817](https://github.com/phingofficial/phing/pulls/817)
 * Fixed composer install issue [\#815](https://github.com/phingofficial/phing/pulls/815)
 * Fixed generation of html reportfiles. [\#798](https://github.com/phingofficial/phing/pulls/798)
 * Added type aware traits. [\#783](https://github.com/phingofficial/phing/pulls/783)
 * Added regex attrib to the filename selector. [\#782](https://github.com/phingofficial/phing/pulls/782)
 * Added casesensitive and handledirsep attribs to the regexp mapper. [\#781](https://github.com/phingofficial/phing/pulls/781)
 * Added casesensitive and handledirsep attribs to the glob mapper. [\#780](https://github.com/phingofficial/phing/pulls/780)
 * Added multline attribute to containsregexp selector. [\#779](https://github.com/phingofficial/phing/pulls/779)
 * Added negate, regexp, casesensitive attribs to linecontainsregexp filter [\#778](https://github.com/phingofficial/phing/pulls/778)
 * Added negate attribute to the `linecontains` filter. [\#777](https://github.com/phingofficial/phing/pulls/777)
 * Fixed log method - HttpGetTask. [\#771](https://github.com/phingofficial/phing/pulls/771)
 * Added stopwatch name to log output. [\#767](https://github.com/phingofficial/phing/pulls/767)
 * Fix: php.ini variable evaluation and "Notice: A non well formed numeric value encountered" [\#761](https://github.com/phingofficial/phing/pulls/761)
 * Added ability logging exceptions. [\#760](https://github.com/phingofficial/phing/pulls/760)
 * Added DependSet task. [\#757](https://github.com/phingofficial/phing/pulls/757)
 * Added FileList support to the TouchTask [\#756](https://github.com/phingofficial/phing/pulls/756)
 * Added osfamily attribute to ExecTask [\#755](https://github.com/phingofficial/phing/pulls/755)
 * Fixed usage of filelist if PathConvert uses a reference. [\#754](https://github.com/phingofficial/phing/pulls/754)
 * Superseded #302 Remove S3 PEAR dependency [\#748](https://github.com/phingofficial/phing/pulls/748)
 * Added relentless task. [\#746](https://github.com/phingofficial/phing/pulls/746)
 * StatisticsListener [\#744](https://github.com/phingofficial/phing/pulls/744)
 * Default exclude task [\#740](https://github.com/phingofficial/phing/pulls/740)
 * Fixed PropertyConditions behavior. [\#739](https://github.com/phingofficial/phing/pulls/739)
 * Fixed deprecated function calls. [\#737](https://github.com/phingofficial/phing/pulls/737)
 * SCA with Php Inspections (EA Extended) [\#731](https://github.com/phingofficial/phing/pulls/731)
 * Added PHPLoc ^4 support. [\#729](https://github.com/phingofficial/phing/pulls/729)
 * Dynamic path for composer task [\#701](https://github.com/phingofficial/phing/pulls/701)
 * Phing Strict Build Mode [\#626](https://github.com/phingofficial/phing/pulls/626)
 * Adding 0 and 1 strings as true and false values in StringHelper. [\#590](https://github.com/phingofficial/phing/pulls/590)
 * Document that in a FileSet include/exclude "foo/" means "foo/**" [\#367](https://github.com/phingofficial/phing/pulls/367)
 * Make basedir property (including its default value) a path relative to the buildfile [\#358](https://github.com/phingofficial/phing/pulls/358)

Jan. 25, 2018 - Phing 2.16.1
----------------------------

This patch release fixes the following issue:

 * Allow Symfony 4 [\#807](https://github.com/phingofficial/phing/pull/807)

Dec. 22, 2016 - Phing 2.16.0
----------------------------

This release contains the following new or improved functionality:

 * Append, Property, Sleep, Sonar and Truncate tasks
 * Improved PHP 7.1 compatibility
 * Various typo and bug fixes, documentation updates

This release will most likely be the last minor update in the 2.x series. Phing 3.x will drop support for PHP < 5.6.

The following issues were closed in this release:

 * phing should get a strict mode \(Trac \#918\) [\#554](https://github.com/phingofficial/phing/issues/554)
 * Can not delete git folders on windows \(Trac \#956\) [\#556](https://github.com/phingofficial/phing/issues/556)
 * Relative symlinks \(Trac \#1124\) [\#567](https://github.com/phingofficial/phing/issues/567)
 * Tests fail under windows \(Trac \#1215\)  [\#578](https://github.com/phingofficial/phing/issues/578)
 * stripphpcomments matches links in html \(Trac \#1219\) [\#579](https://github.com/phingofficial/phing/issues/579)
 * OS detection fails on OSX \(Trac \#1227\) [\#581](https://github.com/phingofficial/phing/issues/581)
 * JsHintTask fails when reporter attribute is not set \(Trac \#1230\) [\#582](https://github.com/phingofficial/phing/issues/582)
 * An issue with 'file' attribute of 'append' task \(v2.15.1\) [\#595](https://github.com/phingofficial/phing/issues/595)
 * An issue with 'append' task when adding a list of files in a directory \(v2.15.1\) [\#597](https://github.com/phingofficial/phing/issues/597)
 * Git auto modified file with phing vendor [\#613](https://github.com/phingofficial/phing/issues/613)
 * phar file not working - \Symfony\Component\Yaml\Parser' not found [\#614](https://github.com/phingofficial/phing/issues/614)
 * JSHint - Support of specific config file path [\#615](https://github.com/phingofficial/phing/issues/615)
 * PHP notice on 7.1: A non well formed numeric value encountered [\#622](https://github.com/phingofficial/phing/issues/622)
 * Sass task fails when PEAR is not installed [\#624](https://github.com/phingofficial/phing/issues/624)
 * sha-512 hash for phing-latest.phar [\#629](https://github.com/phingofficial/phing/issues/629)

Oct. 13, 2016 - Phing 2.15.2
----------------------------

This release fixes a regression introduced in 2.15.1:

 * #593 - Changed behavior in <fileset/> filtering in 2.15.1

Oct. 11, 2016 - Phing 2.15.1
----------------------------

This release fixes a missing include and two bugs:

 * delete fileset /foo.php deletes /baz.foo.php (original Trac issue ID 1264)
 * PhingFile getPathWithoutBase does not work for files outside basedir (original Trac issue ID 1038)

Sep. 14, 2016 - Phing 2.15.0
----------------------------

This release contains the following new or improved functionality:

 * PHP 7.0 compatibility was improved
 * Phing grammar was updated
 * Tasks to work with Mercurial were added
 * Various typo and bug fixes, documentation updates

The following tickets were closed in this release:

 * Error in SassTask on PHP 7 (original Trac issue ID 1263)
 * Fatal error in SassTask when Sass gem is not installed (original Trac issue ID 1262)
 * PHP_CLASSPATH Enviroment Variable (original Trac issue ID 1259)
 * ApigenTask issue (original Trac issue ID 1258)
 * The phpunit-code-coverage version 4.x breaks the phing-tasks-phpunit component (original Trac issue ID 1257)
 * ftpdeploy : [PHP Error] require_once(PEAR.php): failed to open stream: No such file or directory [line 251 of site\vendor\phing\phing\src\Task\Ext\FtpDeploy.php] (original Trac issue ID 1254)
 * Phing gitlog task not return last commit when committer's system time is set forward (original Trac issue ID 1253)
 * First tstamp task is generating wrong timestamp (original Trac issue ID 1249)
 * IsProperty(True/False)Condition doesn't support the 'name' attribute (original Trac issue ID 1247)
 * FailTask with nested condition always fails (original Trac issue ID 1246)
 * Command line argument with "|" character must be quoted (original Trac issue ID 1243)
 * Add documentation for Smarty and ReplaceRegexp tasks (original Trac issue ID 1238)
 * Add Mercurial support (original Trac issue ID 566)

Mar. 10, 2016 - Phing 2.14.0
----------------------------

This release contains the following new or improved functionality:

 * Phing can now emit a specific status code on exit after failing
 * Added IsPropertyTrue/IsPropertyFalse conditions
 * Added IsWritable / IsReadable selectors
 * Added GitDescribe task
 * Added CutDirs mapper
 * Line breaks in property files on Windows machines fixed
 * FileSync task now supports excluding multiple files/directories
 * Various typo and bug fixes, documentation updates

The following tickets were closed in this release:

 * ExecTask documentation has incorrect escape attribute default value (original Trac issue ID 1245)
 * phpunit task -- problem when listener depends on bootstrap (original Trac issue ID 1244)
 * symfonyConsoleTask does not quote path to console (original Trac issue ID 1242)
 * SymfonyConsoleTask's checkreturn / propertyname are not documented (original Trac issue ID 1241)
 * ResolvePath just concatenates if "dir" attribute is present (original Trac issue ID 1239)
 * HttpGetTask should catch HTTP_Request2_Exception, throw BuildException (original Trac issue ID 1237)
 * version-compare condition typo in documentation (original Trac issue ID 1236)
 * misworded sentence in documentation (original Trac issue ID 1235)
 * IsFailure condition always evaluates to TRUE (original Trac issue ID 1234)
 * JsHintTask fails when filename contains double quotes (original Trac issue ID 1231)
 * PropertyTask resolving UTF-8 special chars in file attribute (original Trac issue ID 1198)
 * Update relax-ng schema (original Trac issue ID 1194)
 * Provide SHA512 sum of all generated archives for a release (original Trac issue ID 1132)
 * Verification of changelog file fails when your file is in a directory added in your classpathref (original Trac issue ID 1131)
 * ReplaceTokensWithFile doesn't support begintoken/endtokens with / in them (original Trac issue ID 1046)

Dec. 4, 2015 - Phing 2.13.0
---------------------------

This release contains the following new or improved functionality:

 * '-listener' command line argument
 * SSL connections in FtpDeploy task
 * IsFailure condition
 * Crap4J PHPUnit formatter
 * FirstMatch mapper
 * PhpArrayMapLines filter
 * NotifySend, Attrib tasks
 * Json and Xml command line loggers
 * Property parser now supports YAML files
 * PHPUnit 5.x supported
 * PHP 7 fixes
 * Updated Apigen support
 * PhpCodeSniffer task can now populate a property with used sniffs
 * PHPMD and PhpCodeSniffer task can now cache results to speed up
   subsequent runs
 * Various typo and bug fixes, documentation updates

The following tickets were closed in this release:

 * JSHint and space in the path of the workspace (Windows 7) (original Trac issue ID 1224)
 * Case insensitive switch doesn't work (original Trac issue ID 1221)
 * Add ability to ignore symlinks in zip task (original Trac issue ID 1217)
 * Add support for formatters for PhpLoc task (original Trac issue ID 1212)
 * Disable compression of phing.phar to make it work on hhvm (original Trac issue ID 1187)

Aug. 24, 2015 - Phing 2.12.0
----------------------------

This release contains the following new or improved functionality:

 * Retry, Tempfile, Inifile tasks
 * 'keepgoing' command line mode
 * Fileset support in the Import task
 * EscapeUnicode, Concat filters
 * Profile logger
 * Composite mapper
 * Various typo and bug fixes

The following tickets were closed in this release:

 * When UntarTask fails to extract an archive it should tell why (original Trac issue ID 1208)
 * PackageAsPath Task exists in 2.11, but not in documentation (original Trac issue ID 1207)
 * WaitFor task has maxwaitunit attribute, not WaitUnit (original Trac issue ID 1206)
 * Triple "B.37.1 Supported Nested Tags" header (original Trac issue ID 1205)
 * Wrong type of record task loglevel attribute (original Trac issue ID 1204)
 * Duplicated doc for Apply task, spawn attribute (original Trac issue ID 1203)
 * PHPUnitReport task: package name detection no longer works (original Trac issue ID 1199)
 * Target 'phing.listener.AnsiColorLogger' does not exist in this project. (original Trac issue ID 1196)
 * There is no native method for manipulating .ini files. (original Trac issue ID 1193)
 * phing parallel task should handle workers dying unexpectedly (original Trac issue ID 1191)
 * RegexTask processes backslashes incorrectly (original Trac issue ID 1190)
 * Coverage Report broken for Jenkins PHP Clover (original Trac issue ID 1189)
 * Parameter getValue is null when parameter is equal to 0 (original Trac issue ID 1178)
 * phpdoc2 via phar (original Trac issue ID 1148)

May 20, 2015 - Phing 2.11.0
---------------------------

This release contains the following new or improved functionality:

 * PharData and EchoProperties tasks
 * 'silent' and 'emacs' command line modes
 * Improvements to FileHash and FtpDeploy tasks
 * SuffixLines and Sort filters

The following tickets were closed in this release:

 * Implement pharLocation attribute for PHP_Depend task (original Trac issue ID 1186)
 * Implement pharLocation attribute for PHPMD task (original Trac issue ID 1185)
 * Fatal error in PHPMDTask (original Trac issue ID 1183)
 * Showwarnings doesn't work (original Trac issue ID 1176)
 * Allow more than one code standard review for PHP_CodeSniffer. (original Trac issue ID 1170)
 * Allow for fuzzy parameter for phpcpdPHPCPD (original Trac issue ID 1169)
 * add depth param to GitCloneTask (original Trac issue ID 1162)
 * Update phpcpd & phploc tasks to work with phar versions (original Trac issue ID 1161)
 * Phar version did not provide colorized output (original Trac issue ID 1134)
 * Incremental uploads in ftp deploy task (original Trac issue ID 462)

Feb. 19, 2015 - Phing 2.10.1
----------------------------

This release fixes the following tickets:

 * Phing can't work PHPUnit(PHAR) (original Trac issue ID 1174)
 * [PHP Error] include_once(PHP/PPMD/Renderer/XMLRenderer.php): failed to open stream: No such file or directory (original Trac issue ID 1173)
 * Socket condition does not work (original Trac issue ID 1171)

Feb. 9, 2015 - Phing 2.10.0
---------------------------

This release contains the following new or improved functionality:

 * 'user.home' property on Windows fixed
 * Various documentation updates
 * Added support for listeners configured via phpunit.xml config
 * Basename task
 * Dirname task
 * Diagnostics task
 * FilesMatch condition
 * HasFreeSpace condition
 * PathToFileSet task
 * PhingVersion task/condition
 * PropertyRegex task
 * Recorder task
 * Socket condition
 * Xor condition

The following tickets were closed in this release:

 * PhpCodeSnifferTask incompatible with PHP_CS 2.2.0 (original Trac issue ID 1168)
 * include task can't really have mode (original Trac issue ID 1167)
 * Phing and PHPMD via composer both (original Trac issue ID 1163)
 * Documentation lists covereage-report styledir as required. (original Trac issue ID 1160)
 * phpunit task ignores excludeGroups, groups attributes (original Trac issue ID 1159)
 * Add socket condition (original Trac issue ID 1152)
 * Removing .phar from the phar file makes it crash (original Trac issue ID 1127)
 * Phing 2.8.1 does not support PDepend 2.0 (original Trac issue ID 1120)
 * ZPK Packaging for zend server (original Trac issue ID 856)
 * recorder task (original Trac issue ID 250)

Dec. 3, 2014 - Phing 2.9.1
--------------------------

This releases fixes a Windows regression and adds the following new functionality:

 * Http condition
 * Switch task
 * Throw task

The following tickets were closed in this release:

 * Phing fails to call itself with Exec task (original Trac issue ID 1158)
 * ZIP task ignores ${phing.dir} (original Trac issue ID 1157)
 * phing+windows copy file path (original Trac issue ID 1156)
 * Add http condition (original Trac issue ID 1155)
 * Can't read version information file (original Trac issue ID 1154)
 * Resetting Phing::$msgOutputLevel (original Trac issue ID 1147)

Nov. 25, 2014 - Phing 2.9.0
---------------------------

This release contains the following new or improved functionality:

 * Phing now supports HHVM
 * Stopwatch task added
 * Unit test coverage increased
 * Source code formatted to PSR-2
 * Various bugs and documentation errors fixed

Additionally, the following Trac tickets (see www.phing.info) were fixed in this release:

 * PHPMD Task does not support the format tag (original Trac issue ID 1151)
 * Exclude extra files from composer package (original Trac issue ID 1149)
 * Reduce PhingCall/Foreach log messages (original Trac issue ID 1144)
 * DefaultLogger is not default logger (original Trac issue ID 1140)
 * ParallelTask - error in subtask should fail build (original Trac issue ID 1138)
 * obfuscation-key option for IoncubeEncoderTask does not work (original Trac issue ID 1135)
 * copytask haltonerror = "false" function failure when source dir not exists (original Trac issue ID 1133)
 * Add documentation for Manifest task (original Trac issue ID 1130)
 * ManifestTask md5 hash vs FileHashTask md5 hash not the same (original Trac issue ID 1129)
 * Imported target won't run until there is one with the same name in main build.xml (original Trac issue ID 1128)
 * ApplyTask outputProperty doesn't append (original Trac issue ID 1123)
 * Untar task does not preserve file permissions (original Trac issue ID 1122)
 * Please fix the syntax error in PHP Lint (original Trac issue ID 1121)
 * ArchiveComment Parameter for ZipTask (original Trac issue ID 1104)
 * ReferenceExistsCondition returns true for all UnknownElements (original Trac issue ID 1095)
 * phing -l is listing imported targets twice (original Trac issue ID 1089)
 * Support for running on HHVM (original Trac issue ID 1086)
 * pdepend task does not find dependencies when installed by composer (original Trac issue ID 1084)
 * PHPUnitTask formatter does not create directory if specified "todir" does not exist (original Trac issue ID 1069)
 * Phingcall and Import issues (original Trac issue ID 1068)
 * Composer task has no documentation (original Trac issue ID 1040)
 * SymlinkTaks overwrite fails if target doesn't exist (original Trac issue ID 1012)
 * includePathTask: Allow appending and replacing (original Trac issue ID 965)
 * several phpunit task problems (original Trac issue ID 945)
 * Attribute logoutput to property task (original Trac issue ID 930)
 * Can't delete all subdirectories without directory itself (original Trac issue ID 796)
 * Reformat Phing source code to PSR-2 (original Trac issue ID 441)

Jul. 18, 2014 - Phing 2.8.2
---------------------------

This patch release fixes two regressions.

 * #1111 breaks PHPLint task (original Trac issue ID 1119)
 * Property "X" was circularly defined. (original Trac issue ID 1118)

Jul. 1, 2014 - Phing 2.8.1
--------------------------

This patch release fixes a regression preventing Phing from
being used on machines where PEAR is not installed, as well
as another (unrelated) issue.

 * PHP Fatal Error using Phing on machines without PEAR (original Trac issue ID 1114)
 * setting PhpLintTask interpreter (original Trac issue ID 1111)

Jun. 30, 2014 - Phing 2.8.0
---------------------------

New or improved functionality:

 * The rsync task can now handle remote connections without specifying a username
 * The rsync task now creates remote directories as needed by default
 * Support for PHP MD 2.*
 * Various tasks now support dependencies loaded through composer
 * AutoloaderTask added
 * Various bugs and documentation errors fixed

Additionally, the following Trac tickets (see www.phing.info) were fixed in this release:

 * pdosqlexec doesn't throw exception for the non-first SQL instruction (original Trac issue ID 1108)
 * Add .git and associated files to defaultexcludes attribute (original Trac issue ID 1106)
 * PHPUnitTask: attributes 'groups' and 'excludeGroups' not documented (original Trac issue ID 1105)
 * Phing is not compatible with PHPMD 2.0.0 beta (original Trac issue ID 1102)
 * Add (optional) external deps to suggest section in composer.json (original Trac issue ID 1101)
 * Add composer / PHAR installation instructions to README & web pages (original Trac issue ID 1100)
 * Allow loading of externals through composer [meta ticket] (original Trac issue ID 1099)
 * Phing is not compatible with PHPUnit 4.x (original Trac issue ID 1091)
 * PearPackageFileSet copies files with baseinstalldir incorrectly (original Trac issue ID 1090)
 * Conditions section (5.8) does not correctly link to mentioned tasks (original Trac issue ID 1085)
 * pdepend task does not find dependencies when installed by composer (original Trac issue ID 1084)
 * Support for .dist files (original Trac issue ID 980)
 * Included JSmin has non-free license (original Trac issue ID 975)
 * includePathTask: talk about appending/prepending (original Trac issue ID 964)

Feb. 13, 2014 - Phing 2.7.0
---------------------------

New or improved functionality:

 * Support for PHP CodeSniffer 1.5, PHP Copy&Paste Detector 2.0 and PHPLOC 2.0
 * Composer support for PHPCPD and PhpDocumentor tasks
 * Fixed / improved error handling in various places
 * More unit / regression tests added
 * Various bugs and documentation errors fixed

Additionally, the following Trac tickets (see www.phing.info) were fixed in this release:

 * PhpDocumentor2Task: add support for default package name (original Trac issue ID 1083)
 * Tasks in root target are executed twice (original Trac issue ID 1082)
 * Documentation of AvailableTask does not link to conditions page (original Trac issue ID 1081)
 * IoncubeEncoderTask does not support PHP 5.4 (original Trac issue ID 1078)
 * Phing silently died, when cant read build.xml (original Trac issue ID 1073)
 * PHPCS 1.5.0 breaks PHPCodeSniffer Task (original Trac issue ID 1070)
 * Formatter 'brief' not implemented when using Unittest task (original Trac issue ID 1064)
 * PHPCPD 2.0 breaks PHPCPD Task (original Trac issue ID 1063)
 * AvailableTask throws exception when filepath contains duplicates (original Trac issue ID 1062)
 * phing exits with return code 0 when there is unknown argument (original Trac issue ID 1059)
 * pdo exception thrown from pdosqlexec not properly handled (original Trac issue ID 1057)
 * filesyncTask: problem (error?) with verbose (-v) option (original Trac issue ID 1056)
 * Missing or erroneous definition in phing-grammar.rng (original Trac issue ID 1054)
 * Add composer support for phpdoc2 task (original Trac issue ID 1053)
 * phing 2.6.1 - impossible upgrade (original Trac issue ID 1051)
 * PHPLocTask broken with recent phploc updates (original Trac issue ID 1045)
 * Using fileset in echo does not list subdirectories (original Trac issue ID 1044)
 * Fix UnknownElement wrapping and configuring (original Trac issue ID 1042)
 * phpcpd tasks does not find dependencies when installed by composer (original Trac issue ID 1035)
 * Improving debuggability of errors in custom code (original Trac issue ID 1034)
 * FileSync Port (original Trac issue ID 1032)
 * JsMin task creates directories with 0700 permissions (original Trac issue ID 1030)
 * Change visibility of FailTask variables (original Trac issue ID 1028)
 * MailTask backend configuration (original Trac issue ID 1021)
 * Invalid error about refid attribute when specifying multiple targets (original Trac issue ID 1010)
 * certain liquibase tasks (rollback, tag and update) do not check return value (original Trac issue ID 1009)
 * Clarify pdoexec autocommit/transactions (original Trac issue ID 994)
 * GitCommit: add fileset support (original Trac issue ID 991)
 * Improve documentation about including custom tasks (original Trac issue ID 984)
 * Selenium with PHPUnit: browser configurations are not processed (original Trac issue ID 983)
 * svn switches: recursive (original Trac issue ID 978)
 * phpunitreport: broken html for test suite names containing "/" (original Trac issue ID 976)
 * Namespace support for extensions (PSR0 support) (original Trac issue ID 650)

Aug. 27, 2013 - Phing 2.6.1
---------------------------

This patch release fixes a regression when setting properties
in then/else blocks.

Note: the fix currently disables support for custom conditions,
full support will be restored in Phing 2.7.0.

 * Properties within then/else blocks are not expanded (original Trac issue ID 1041)

Aug. 21, 2013 - Phing 2.6.0
---------------------------

New or improved functionality:

 * Docbook5 documentation is now the main documentation; output targets
   are 'hlhtml', 'chunkhtml', 'hlpdf', 'epub' and 'webhelp'
 * HttpRequest task supports POST request
 * PharPackage task supports PKCS#12 certificate stores
 * WikiPublish task was added
 * Smarty task is now compatible with Smarty 3
 * A new logger 'TargetLogger' was added, displaying the execution time for each target
 * Composer task and package were updated
 * More unit / regression tests added
 * Various bugs and documentation errors fixed

Additionally, the following Trac tickets (see www.phing.info) were fixed in this release:

 * PropertyTask docs is wrong (original Trac issue ID 1037)
 * Error in ApplyTask->executeCommand() (original Trac issue ID 1036)
 * PhpDocumentor2 task broken with latest phpdoc version (original Trac issue ID 1029)
 * RegexpMapper uses deprecated PREG_REPLACE_EVAL (original Trac issue ID 1027)
 * PHPLocTask fails when installed via composer (original Trac issue ID 1025)
 * Argument 1 passed to IniFileTokenReader::setFile() must be an instance of PhingFile (original Trac issue ID 1023)
 * [PHP Error] Illegal string offset 'filename' [line 149 of /usr/share/pear/phing/tasks/ext/ExtractBaseTask.php] (original Trac issue ID 1020)
 * phing does not allow phpunit to echo (original Trac issue ID 1015)
 * Problem with spaces in output redirection path (original Trac issue ID 1011)
 * <gitcommit .../> does not work because task definition is missing in defaults.properties + another bug (original Trac issue ID 1004)
 * 2 php syntax bugs in GitCommitTask (original Trac issue ID 1003)
 * Make phing.phar work out of the box (original Trac issue ID 1000)
 * phing-2.5.0.phar Can't load default task list (original Trac issue ID 999)
 * passthru will redirect stderr (original Trac issue ID 993)
 * Prompting for a property value when it is not set results in a repeated input message (original Trac issue ID 990)
 * Git Commit Task missing from docs (original Trac issue ID 985)
 * FileUtil::copyFile(): $preserveLastModified causes empty symlink target file (original Trac issue ID 981)
 * FileSyncTask missing from docbook5 documentation (original Trac issue ID 970)
 * phing unit tests nice on all platforms (original Trac issue ID 966)
 * Load phpdepend dependency only when they are used (original Trac issue ID 920)
 * Move to docbook5 documentation (original Trac issue ID 906)
 * pdosqlexec: add delimiterType=none (default), clarify delimiter documentation (was: pdosqlexec triggers segmentation fault) (original Trac issue ID 438)

Feb. 16, 2013 - Phing 2.5.0
---------------------------

This release addresses the following issues:

 * svncommit: invalid switch ignoreexternals (original Trac issue ID 979)
 * phpunit Task doesn't support @codeCoverageIgnore[...] comments (original Trac issue ID 977)
 * SvnCopyTask: remove "force" from documentation (original Trac issue ID 972)
 * TokenSource does not work (original Trac issue ID 971)
 * PHPUnit task does not report diffs for failed assertions (original Trac issue ID 969)
 * Proper handling of STDOUT and STDERR (original Trac issue ID 968)
 * XSLT task fails with fatal error on PHP 5.4 (original Trac issue ID 963)
 * DbDeploy: infinite loop in case if directory not found (original Trac issue ID 962)
 * DbDeploy: checkall output isn't informative (original Trac issue ID 961)
 * Documentation of Dbdeploy task (original Trac issue ID 960)
 * Bug in SvnListTask Version 2.4.14 (original Trac issue ID 959)
 * Property wrapped in if/then structure is not substituted by it's value (original Trac issue ID 958)
 * Paths becoming part of S3 file names on Windows (original Trac issue ID 954)
 * Add PHP extension check to Available Task (original Trac issue ID 953)
 * Properly document how to load environment variables as properties (original Trac issue ID 952)
 * S3Put throws "Source is not set" exception (original Trac issue ID 951)
 * SymfonyConsoleTask improvements: checkreturn and output of command (original Trac issue ID 949)
 * AvailableTask does not work on unix domain sockets (original Trac issue ID 947)
 * <target hidden="true> is undocumented (original Trac issue ID 946)
 * ZendGuardEncode under Windows 7 (original Trac issue ID 941)
 * DbDeployTask applied_by username is hardcoded and cannot be changed (original Trac issue ID 937)
 * phpcodesniffertask does not work on CSS and JS files (original Trac issue ID 935)
 * SshTask Methods Options (original Trac issue ID 932)
 * JSL Lint Task - Halt on warning (original Trac issue ID 921)
 * Add preservepermissions flag to copy task (original Trac issue ID 910)
 * Add ApplyTask (original Trac issue ID 898)
 * -D option doesn't work with a space after it (original Trac issue ID 838)
 * Phar package does not work on Windows platforms (original Trac issue ID 599)

Nov. 29, 2012 - Phing 2.4.14
----------------------------

This release addresses the following issues:

  * phing/phingdocs bad md5sum (original Trac issue ID 944)
  * If task with "equals" directly in "project" tag does not work (original Trac issue ID 943)
  * Typo in tasks/ext/dbdeploy/DbmsSyntaxOracle.php (original Trac issue ID 942)
  * Add username/password to svn info/lastrevision/list/log task docs (original Trac issue ID 939)
  * XSLT filter fails when libxslt security present in php (original Trac issue ID 938)

Starting from this version, Phing releases and release numbers will follow
the Semantic Versioning (www.semver.org) principle.

Nov. 20, 2012 - Phing 2.4.13
----------------------------

This release updates the composer package, adds a phploc task and improved
support for phpDocumentor 2 and IonCube 7, improves the unit tests,
clarifies the documentation in a number of places, and addresses
the following issues:

  * PHPLoc 1.7 broken (original Trac issue ID 933)
  * PHP_CodeSniffer throws errors with CodeSniffer 1.4.0 (original Trac issue ID 931)
  * Can not pass empty string (enclosed in double quotes) as exec task argument (original Trac issue ID 929)
  * Fatal error with ZipTask when zip extension is not loaded (original Trac issue ID 928)
  * PHPCPD upgrade breaks PHPCPD task (original Trac issue ID 927)
  * FtpDeployTask: Missing features and patch for them (chmod and only change if different) (original Trac issue ID 926)
  * Problem with spaces in error redirection path. (original Trac issue ID 925)
  * Update to PEAR::VersionControl_SVN 0.5.0 (original Trac issue ID 924)
  * Introduce build file property that contains the build file's directory (original Trac issue ID 922)
  * path with special characters does not delete (original Trac issue ID 915)
  * Replace __DIR__ (original Trac issue ID 909)
  * Add filterchain support to the property task (original Trac issue ID 905)
  * TarTask should raise error if zlib extension not installed (original Trac issue ID 904)
  * Cannot redeclare class phpDocumentor\Bootstrap (original Trac issue ID 903)
  * SvnBaseTask and subversion 1.7 (original Trac issue ID 902)
  * phpunitreport create html's classes files in wrong folder (original Trac issue ID 901)
  * phpdoc2 example has error (original Trac issue ID 900)
  * error in includepath when calling more than once (original Trac issue ID 895)
  * Phing will run bootstrap before first task but clean up autoloader before second task (original Trac issue ID 893)
  * Concatenate property lines ending with backslash (original Trac issue ID 892)
  * Symfony console task: space within the arguments, not working on windows (original Trac issue ID 891)
  * Allow custom child elements (original Trac issue ID 890)
  * Documentation error for CvsTask setfailonerror (original Trac issue ID 888)
  * Error throwing in PDOSQLExecTask breaking trycatch (original Trac issue ID 886)
  * svnlist fails on empty directories (original Trac issue ID 884)
  * Dbdeploy does not retrieve changelog number with oracle (original Trac issue ID 882)
  * Silent fail on delete tasks (original Trac issue ID 881)
  * Add phploc task (original Trac issue ID 880)
  * phpcpd task should check external dep in main() (original Trac issue ID 867)
  * Code coverage not showing "not executed" lines (original Trac issue ID 866)
  * MoveTask ignores fileset (original Trac issue ID 863)
  * GrowlNotifyTask to be notified on long-task when they are finished (original Trac issue ID 845)
  * Allow custom conditions (original Trac issue ID 813)
  * Allow loading of phpunit.xml in phpunit task (original Trac issue ID 751)
  * ReplaceRegexp problem with newline as replace string (original Trac issue ID 208)

Apr. 6, 2012 - Phing 2.4.12
---------------------------

  * Add 'level' attribute to resolvepath task (original Trac issue ID 877)
  * JslLint Task is_executable() broken (original Trac issue ID 876)
  * ParallelTask.php is not PHP 5.2 compatible (original Trac issue ID 874)
  * SvnBaseTask: getRecursive (original Trac issue ID 860)
  * Custom build log mailer (original Trac issue ID 539)
  * an ability to turn phpLint verbose ON and OFF (original Trac issue ID 406)

Apr. 4, 2012 - Phing 2.4.11
---------------------------

  * Can't find ParallelTask.php (original Trac issue ID 870)

Apr. 3, 2012 - Phing 2.4.10
---------------------------

  * ReplaceTokens can't work with '/' char (original Trac issue ID 872)
  * Can't find ParallelTask.php (original Trac issue ID 870)
  * Git Clone clones into wrong directory (original Trac issue ID 868)
  * static call to a non-static function PhingFile.php::getTempdir() (original Trac issue ID 865)
  * PropertyTask with file. Can't use a comment delimiter in the value. (original Trac issue ID 854)
  * PHP Error with HttpGetTask (original Trac issue ID 853)
  * Several minor errors in documentation of core tasks (original Trac issue ID 852)
  * RNG grammar hasn't been updated to current version (original Trac issue ID 851)
  * Typo in documentation - required attributes for project (original Trac issue ID 850)
  * Symfony 2 Console Task (original Trac issue ID 849)
  * Add support for RNG grammar in task XmlLint (original Trac issue ID 847)
  * RNG grammar is wrong for task 'foreach' (original Trac issue ID 846)
  * symlink task - overwrite not working (original Trac issue ID 844)
  * "verbose" option should print fileset/filelist filenames before execution, not afterwards (original Trac issue ID 843)
  * Prevent weird bugs: raise warning when a target tag contains no ending tag (original Trac issue ID 840)
  * JSL-Check faulty (original Trac issue ID 835)
  * ExecTask documentation has incorrect escape attribute default value (original Trac issue ID 834)
  * Exec task args with special characters cannot be escaped (original Trac issue ID 833)
  * SelectorUtils::matchPath matches **/._* matches dir/file._name (original Trac issue ID 828)
  * Type selector should treat symlinks to directories as such (original Trac issue ID 820)
  * Make it easy to add new inherited types to phing: Use addFileset instead of createFileset (original Trac issue ID 790)
  * Support for filelist in UpToDateTask (original Trac issue ID 772)
  * fix CvsTask documentation (original Trac issue ID 671)
  * More detailed backtrace in debug mode (patch) (original Trac issue ID 587)
  * Extend mail task to include attachments (original Trac issue ID 519)
  * schema file for editors and validation (original Trac issue ID 419)
  * Run a task on BuildException (original Trac issue ID 334)

Dec. 29, 2011 - Phing 2.4.9
---------------------------

  * PHPMDTask should check external dep in main() (original Trac issue ID 837)
  * DocBlox task breaks with version 0.17.0: function getThemesPath not found (original Trac issue ID 836)
  * dbdeploy undo script SQL is not formatted correctly (original Trac issue ID 831)
  * rSTTask: add debug statement when creating target directory (original Trac issue ID 822)
  * phingcall using a lot of memory (original Trac issue ID 821)
  * Documentation for SvnUpdateTask is outdated (original Trac issue ID 819)
  * [patch] Add overwrite option to Symlink task (original Trac issue ID 818)
  * Adding the "trust-server-cert" option to SVN tasks (original Trac issue ID 817)
  * Fix notice in SimpleTestXmlResultFormatter (original Trac issue ID 816)
  * phpunitreport path fails on linux (original Trac issue ID 811)
  * AvailableTask resolving symbolic links (original Trac issue ID 810)
  * SVN tasks do not always show error message (original Trac issue ID 807)
  * Untar : allow overwriting of newer files when extracting (original Trac issue ID 795)
  * PharTask is very slow for big project (original Trac issue ID 782)
  * Add waitFor task (original Trac issue ID 776)
  * Incompatibility when copying from Windows to Linux on ScpTask (original Trac issue ID 736)
  * talk about invalid property values (original Trac issue ID 709)
  * More descriptive error messages in PharPackageTask (original Trac issue ID 697)
  * Properties: global or local in tasks? (original Trac issue ID 674)
  * Allow ChownTask to change only group (original Trac issue ID 653)
  * verbose level in ExpandPropertiesFilter (original Trac issue ID 619)

Nov. 2, 2011 - Phing 2.4.8
--------------------------

  * Class 'PHPCPD_Log_XML' not found in /home/m/www/elvis/vendor/phpcpd/PHPCPD/Log/XML/PMD.php on line 55 (original Trac issue ID 814)
  * Fix PHPUnit 3.6 / PHP_CodeCoverage 1.1.0 compatibility (original Trac issue ID 812)
  * Bad example for the <or> selector (original Trac issue ID 808)
  * phing executable has bug in ENV/PHP_COMMAND (original Trac issue ID 805)
  * PhpUnitTask overwrites autoload stack (original Trac issue ID 804)
  * PhpCodeSnifferTask doesn't pass files encoding to PHP_CodeSniffer (original Trac issue ID 801)
  * CoverageReportTask fails with "runtime error" on PHP 5.4.0beta1 (original Trac issue ID 800)
  * DbDeploy does not support pdo-dblib (original Trac issue ID 799)
  * ReplaceTokensWithFile - postfix attribute ignored (original Trac issue ID 798)
  * PhpLintTask performance improvement (original Trac issue ID 797)
  * Fix rSTTask to avoid the need of PEAR every time (original Trac issue ID 794)
  * Corrected spelling of name (original Trac issue ID 793)
  * EchoTask: Fileset support (original Trac issue ID 792)
  * rSTTask unittests fix (original Trac issue ID 789)
  * rSTTask documentation: fix examples (original Trac issue ID 788)
  * Add pearPackageFileSet type (original Trac issue ID 787)
  * method execute doesn't exists in CvsTask.php (original Trac issue ID 785)
  * Refactor DocBlox task to work with DocBlox 0.14+ (original Trac issue ID 784)
  * SvnExportTask impossible to export current version from working copy (original Trac issue ID 783)
  * phplint task error summary doesn't display the errors (original Trac issue ID 779)
  * ScpTask: mis-leading error message if 'host' attribute is not set (original Trac issue ID 775)
  * Support for filelist in UpToDateTask (original Trac issue ID 772)
  * Keep the RelaxNG grammar in sync with the code/doc (original Trac issue ID 770)
  * Writing Tasks/class properties: taskname not correctly used (original Trac issue ID 707)
  * PlainPHPUnitResultFormatter does not display errors if @dataProvider was used (original Trac issue ID 655)
  * [PATCH] Add mapper support to ForeachTask (original Trac issue ID 578)
  * 2 validargs to input task does not display defaults correctly (original Trac issue ID 552)

Aug. 19, 2011 - Phing 2.4.7.1
-----------------------------

This is a hotfix release.

  * Fix PHP 5.3 dependency in CoverageReportTask (original Trac issue ID 774)
  * Fix for Ticket #744 breaks PHPCodeSnifferTask's nested formatters (original Trac issue ID 773)

Aug. 18, 2011 - Phing 2.4.7
---------------------------

This release fixes and improves several tasks (particularly the DocBlox
task), adds OCI/ODBC support to the dbdeploy task and introduces
a task to render reStructuredText.

  * Undefined offset: 1 [line 204 of /usr/share/php/phing/tasks/ext/JslLintTask.php] (original Trac issue ID 771)
  * PharPackageTask: metadata should not be required (original Trac issue ID 767)
  * The DocBlox task does not load the markdown library. (original Trac issue ID 766)
  * CoverageReportTask incorrectly considers dead code to be unexecuted (original Trac issue ID 765)
  * Gratuitous unit test failures on Windows (original Trac issue ID 762)
  * SelectorUtils::matchPath() directory matching broken (original Trac issue ID 760)
  * DocBloxTask throws an error when using DocBlox 0.12.2 (original Trac issue ID 759)
  * Grammar error in ChmodTask documentation (original Trac issue ID 757)
  * PharPackageTask Web/Cli stub path is incorrect (original Trac issue ID 755)
  * ExecTask: <arg> support (original Trac issue ID 754)
  * ExecTask: Unit tests and refactoring (original Trac issue ID 753)
  * Declaration of Win32FileSystem::compare() (original Trac issue ID 752)
  * Enable process isolation support in the PHPUnit task (original Trac issue ID 750)
  * Improve "can't load default task list" message (original Trac issue ID 747)
  * MkdirTask mode param mistake (original Trac issue ID 745)
  * PHP_CodeSniffer formatter doesn't work with summary (original Trac issue ID 744)
  * ExecTask docs: link os.name in os attribute (original Trac issue ID 742)
  * ExecTask: missing docs for "output", "error" and "level" (original Trac issue ID 741)
  * PHPMDTask: "InvalidArgumentException" with no globbed files. (original Trac issue ID 740)
  * Making the jsMin suffix optional (original Trac issue ID 739)
  * PHPCPDTask: omitting 'outfile' attribute with 'useFIle="false"' (original Trac issue ID 737)
  * CopyTask can't copy broken symlinks when included in fileset (original Trac issue ID 735)
  * DeleteTask cannot delete dangling symlinks (original Trac issue ID 733)
  * Implement filepath support in Available Task (original Trac issue ID 731)
  * rSTTask to render reStructuredText (original Trac issue ID 720)
  * Add support to Oracle (OCI) in DbDeployTask (original Trac issue ID 658)
  * ODBC in DbDeployTask (original Trac issue ID 580)
  * copy task bails on symbolic links (filemtime) (original Trac issue ID 553)
  * PDO cannot handle PL/Perl function creation statements in PostgreSQL (original Trac issue ID 499)

Jul. 12, 2011 - Phing 2.4.6
---------------------------

This release fixes a large number of issues, improves a number of tasks
and adds several new tasks (SVN log/list, DocBlox and LoadFile). 

  * execTask fails to chdir if the chdir parameter is a symlink to a dir (original Trac issue ID 732)
  * phpunitreport: styledir not required (original Trac issue ID 730)
  * CopyTask fails when todir="" does not exist (original Trac issue ID 729)
  * Clarify documentation for using AvailableTask as a condition (original Trac issue ID 725)
  * setIni() fails with memory_limit not set in Megabytes (original Trac issue ID 723)
  * TouchTask: file not required? (original Trac issue ID 719)
  * mkdir: are parent directories created? (original Trac issue ID 718)
  * Fix for mail task documentation (original Trac issue ID 715)
  * expectSpecificBuildException fails to detect wrong exception message (original Trac issue ID 712)
  * typo in docs: "No you can set" (original Trac issue ID 708)
  * Advanced task example missing (original Trac issue ID 706)
  * Missing links in Writing Tasks: Summary (original Trac issue ID 705)
  * Case problem in "Writing Tasks" with setMessage (original Trac issue ID 704)
  * missing links in "Package Imports" (original Trac issue ID 703)
  * Setting more then two properties in command line not possible on windows (original Trac issue ID 701)
  * Add loadfile task (original Trac issue ID 699)
  * Add documentation for patternset element to user guide (original Trac issue ID 698)
  * CoverageReportTask doesn't recognize UTF-8 source code (original Trac issue ID 696)
  * phpunit Task doesn't support @codeCoverageIgnore[...] comments (original Trac issue ID 695)
  * Class 'GroupTest' not found in /usr/share/php/phing/tasks/ext/simpletest/SimpleTestTask.php on line 158 (original Trac issue ID 692)
  * foreach doesn't work with filelists (original Trac issue ID 691)
  * Support DocBlox (original Trac issue ID 690)
  * Improve documentation about selectors (original Trac issue ID 689)
  * SshTask Adding (+propertysetter, +displaysetter) (original Trac issue ID 688)
  * SvnLogTask and SvnListTask (original Trac issue ID 685)
  * Loading custom tasks should use the autoloading mechanism (original Trac issue ID 682)
  * phpunit report does not work with a single testcase (original Trac issue ID 681)
  * phpunitreport: make tables sortable (original Trac issue ID 680)
  * IoncubeEncoderTask improved (original Trac issue ID 679)
  * new listener HtmlColorLogger (original Trac issue ID 673)
  * DbDeployTask::getDeltasFilesArray has undefined variable (original Trac issue ID 672)
  * fix CvsTask documentation (original Trac issue ID 671)
  * DirectoryScanner: add darcs to default excludes (original Trac issue ID 670)
  * Empty Default Value Behaves Like the Value is not set (original Trac issue ID 668)
  * Document how symbolic links and hidden files are treated in copy task (original Trac issue ID 667)
  * __toString for register slots (original Trac issue ID 663)
  * Hiding the command that is executed with "ExecTask" (original Trac issue ID 662)
  * optionally skip version check in codesniffer task (original Trac issue ID 659)
  * fileset not selecting folders (original Trac issue ID 654)
  * PDOSQLExec task doesn't close the DB connection before throw an exception or at the end of the task. (original Trac issue ID 652)
  * ERROR: option "-o" not known with phpcs version 1.3.0RC2 and phing/phpcodesniffer 2.4.4 (original Trac issue ID 642)
  * Add verbose mode for SCPTask (original Trac issue ID 639)
  * ignored autocommit="false" in PDOTask? (original Trac issue ID 635)
  * CoverageThresholdTask needs exclusion option/attribute (original Trac issue ID 632)
  * Coverage threshold message is too detailed... (original Trac issue ID 626)
  * PhpDocumentor prematurely checks for executable (original Trac issue ID 616)
  * Would be nice to have -properties=<file> CLI option (original Trac issue ID 613)
  * Attribute "title" is wanted in CoverageReportTask (original Trac issue ID 611)
  * Tweak test failure message from PHPUnitTask (original Trac issue ID 608)
  * PhpLintTask don't log all errors for each file (original Trac issue ID 591)
  * Make PatchTask silent on FreeBSD (original Trac issue ID 563)
  * Support of filelist in CodeCoverageTask (original Trac issue ID 546)
  * pearpkg2: unable to specify different file roles (original Trac issue ID 527)
  * jslint warning logger (original Trac issue ID 521)

Mar. 3, 2011 - Phing 2.4.5
--------------------------

This release fixes several issues, and reverts the changes
that introduced the ComponentHelper class.

  * Wrong example of creating task in stable documentation. (original Trac issue ID 657)
  * Many erratas on the "Getting Started"-page. (original Trac issue ID 656)
  * Messages of ReplaceTokens should be verbose (original Trac issue ID 651)
  * 2.4.4 packages contains .rej and .orig files in release tarball (original Trac issue ID 641)
  * "phing -q" does not work: "Unknown argument: -q" (original Trac issue ID 640)
  * php print() statement outputting to stdout (original Trac issue ID 634)
  * PDOSQLExec fails with Fatal error: Class 'LogWriter' not found in [...]/PDOSQLExecFormatterElement (original Trac issue ID 624)
  * 2.4.5RC1 requires PHPUnit erroneously (original Trac issue ID 623)
  * PhpLintTask outputs all messages (info and errors) to same loglevel (original Trac issue ID 621)
  * phpcodesniffer task changes Phing build working directory (original Trac issue ID 614)
  * BUG: AdhocTaskdefTask fails when creating a task that extends from an existing task (original Trac issue ID 610)
  * v 2.4.4 broke taskdef for tasks following PEAR naming standard (original Trac issue ID 607)
  * Add support to PostgreSQL in DbDeployTask (original Trac issue ID 603)
  * Add HTTP_Request2 to optional dependencies (original Trac issue ID 601)
  * typo in ReplaceRegexpTask (original Trac issue ID 600)
  * Wrong version for optional Services_Amazon_S3 dependency (original Trac issue ID 598)
  * PhpDependTask no more compatible with PDepend since 0.10RC1 (original Trac issue ID 596)
  * Ssh/scp task: Move ssh2_connect checking from init to main (original Trac issue ID 593)
  * command line "-D" switch not handled correctly under windows (original Trac issue ID 564)
  * Wrong file set when exclude test/**/** is used (original Trac issue ID 544)

Dec. 2, 2010 - Phing 2.4.4
--------------------------

This release fixes several issues.

  * FilterChain without ReplaceTokensWithFile creator (original Trac issue ID 595)
  * Taskdef in phing 2.4.3 was broken! (original Trac issue ID 594)
  * PhpLintTask don't flag files that can't be parsed as bad files (original Trac issue ID 590)
  * Mail Task don't show recipients list on log (original Trac issue ID 589)
  * Add (optional) dependency to VersionControl_Git and Services_Amazon_S3 packages (original Trac issue ID 588)
  * Same line comments in property files are included in the property value (original Trac issue ID 585)
  * XmlLintTask - check well-formedness only (original Trac issue ID 570)
  * Boolean properties get incorrectly expanded (original Trac issue ID 568)
  * Wrong file set when exclude test/**/** is used (original Trac issue ID 544)
  * DbDeployTask: Undo script wrongly generated (original Trac issue ID 536)

Nov. 12, 2010 - Phing 2.4.3
---------------------------

This release adds tasks to interface with Git and Amazon S3, adds support for PHPUnit 3.5,
and fixes numerous issues.

  * UnixFileSystem::compare() is broken (original Trac issue ID 583)
  * Add haltonerror attribute to copy/move tasks (original Trac issue ID 582)
  * XmlProperty creating wrong properties (original Trac issue ID 581)
  * SVN commands fail on Windows XP (original Trac issue ID 577)
  * xmlproperty - misplaced xml attributes (original Trac issue ID 575)
  * Task "phpcodesniffer" broken, no output (original Trac issue ID 574)
  * ImportTask don't skipp file if optional is set to true (original Trac issue ID 572)
  * [PATCH] Compatibility with PHPUnit 3.5. (original Trac issue ID 560)
  * UpToDate not override value of property when target is called by phingcall (original Trac issue ID 559)
  * STRICT Declaration of UnixFileSystem::getBooleanAttributes() should be compatible with that of FileSystem::getBooleanAttributes() (original Trac issue ID 555)
  * Patch to force PhpDocumentor to log using phing (original Trac issue ID 554)
  * SVN Switch Task (original Trac issue ID 551)
  * Ability to convert encoding of files (original Trac issue ID 550)
  * ScpTask doesn't finish the transfer properly (original Trac issue ID 549)
  * The new attribute version does not work (original Trac issue ID 547)
  * d51PearPkg2Task: Docs link wrong (original Trac issue ID 543)
  * JslLintTask: wrap conf parameter with escapeshellarg (original Trac issue ID 542)
  * Install documentation incorrect/incomplete (original Trac issue ID 537)
  * DbDeployTask: Undo script wrongly generated (original Trac issue ID 536)
  * Task for downloading a file through HTTP (original Trac issue ID 534)
  * cachefile parameter of PhpLintTask also caches erroneous files (original Trac issue ID 531)
  * XmlLintTask does not stop buid process when schema validation fails (original Trac issue ID 530)
  * d51pearpkg2: setOptions() call does not check return value (original Trac issue ID 529)
  * pearpkg2: extdeps and replacements mappings not documented (original Trac issue ID 526)
  * pearpkg2: minimal version on dependency automatically set max and recommended (original Trac issue ID 525)
  * pearpkg2: maintainers mapping does not support "active" tag (original Trac issue ID 524)
  * Need SvnLastChangedRevisionTask to grab the last changed revision for the current working directory (original Trac issue ID 520)
  * [PHP Error] file_put_contents(): Filename cannot be empty in phpcpdesniffer task (original Trac issue ID 518)
  * Version tag doesn't increment bugfix portion of the version (original Trac issue ID 513)
  * Properties not being set on subsequent sets. (original Trac issue ID 511)
  * to show test name when testing fails (original Trac issue ID 510)
  * formatter type "clover" of task "phpunit" doesn't generate coverage according to task "coverage-setup" (original Trac issue ID 501)
  * FtpDeployTask is very silent, error messages are not clear (original Trac issue ID 488)
  * Should be able to ignore a task when listing them from CLI (original Trac issue ID 455)
  * Add Git Support (original Trac issue ID 369)

Jul. 28, 2010 - Phing 2.4.2
---------------------------

  * Phing.php setIni() does not honor -1 as unlimited (original Trac issue ID 509)
  * Patch to allow -D<option> with no "=<value>" (original Trac issue ID 506)
  * PHP Documentor Task not correctly documented (original Trac issue ID 503)
  * Add repository url support to SvnLastRevisionTask (original Trac issue ID 502)
  * static function call in PHPCPDTask (original Trac issue ID 500)
  * References to Core types page are broken (original Trac issue ID 498)
  * __autoload not being called (original Trac issue ID 496)
  * Add executable attribute in JslLint task (original Trac issue ID 492)
  * PearPackage Task fatal error trying to process Fileset options (original Trac issue ID 489)
  * Allow files in subdirectories in ReplaceTokensWithFile filter (original Trac issue ID 487)
  * PHP Errors in PDOSQLExecTask (original Trac issue ID 486)
  * ReplaceTokensWithFile filter does not allow HTML translation to be switched off (original Trac issue ID 485)
  * Make handling of incomplete tests when logging XML configurable (original Trac issue ID 484)
  * Bug in FileUtils::copyFile() on Linux - when using FilterChains, doesn't preserve attributes (original Trac issue ID 483)
  * Bug in ChownTask with verbose set to false (original Trac issue ID 482)
  * ExportPropertiesTask does not export all the initialized properties (original Trac issue ID 480)
  * HttpRequestTask should NOT validate output if regex is not provided (original Trac issue ID 477)
  * Bad Comparisons in FilenameSelector (possibly others) (original Trac issue ID 474)
  * CPanel can't read Phing's Zip Files (original Trac issue ID 473)
  * Add a multiline option to regex replace filter (original Trac issue ID 472)
  * ChownTask throws exception if group is given (original Trac issue ID 471)
  * CopyTask does not accept a FileList as only source of files (original Trac issue ID 468)
  * coverage of abstract class/method is always ZERO (original Trac issue ID 467)
  * incomplete logging in coverage-threshold (original Trac issue ID 466)
  * PatchTask should support more options (original Trac issue ID 465)
  * Broken Links in coverage report (original Trac issue ID 463)
  * version tag in project node (original Trac issue ID 461)

Mar. 10, 2010 - Phing 2.4.1
---------------------------

  * FtpDeployTask error (original Trac issue ID 460)
  * PHPCodeSniffer Task throws Exceptions (original Trac issue ID 458)
  * Fileset's dir should honor expandsymboliclinks (original Trac issue ID 456)
  * ZipTask creates ZIP file but doesn't set file/dir attributes (original Trac issue ID 449)
  * PatchTask (original Trac issue ID 448)
  * SVNCopy task is not documented (original Trac issue ID 447)
  * Add documentation describing phpdocext (original Trac issue ID 446)
  * PhpCodeSnifferTask fails to generate a checkstyle-like output (original Trac issue ID 444)
  * HttpRequestTask is very desirable (original Trac issue ID 443)
  * public key support for scp and ssh tasks (original Trac issue ID 442)
  * Windows phing.bat can't handle PHP paths with spaces (original Trac issue ID 436)
  * Phing download link broken in bibliography (original Trac issue ID 435)
  * Error in Documentation in Book under Writing a simple Buildfile (original Trac issue ID 433)
  * would be nice to create CoverateThresholdTask (original Trac issue ID 432)
  * integrate Phing with PHP Mess Detector and PHP_Depend (original Trac issue ID 431)
  * FtpDeployTask is extremely un-verbose... (original Trac issue ID 430)
  * Ability to specify the default build listener in build file (original Trac issue ID 428)
  * SvnExport task documentation does not mention "revision" property (original Trac issue ID 426)
  * ExportProperties class incorrectly named (original Trac issue ID 421)
  * Typo in setExcludeGroups function of PHPUnitTask (original Trac issue ID 420)
  * Minor improvement for PhpLintTask (original Trac issue ID 418)

Jan. 17, 2010 - Phing 2.4.0
---------------------------

  * PhpLintTask: retrieving bad files (original Trac issue ID 414)
  * PDOSQLExecTask does not recognize "delimiter" command (original Trac issue ID 413)
  * PhpEvalTask calculation should not always returns anything (original Trac issue ID 411)
  * Allow setting alias for Phar files as well as a custom stub (original Trac issue ID 410)
  * Delete directories fails on '[0]' name (original Trac issue ID 384)

Dec. 17, 2009 - Phing 2.4.0 RC3
-------------------------------

  * some error with svn info (original Trac issue ID 407)
  * an ability to turn phpLint verbose ON and OFF (original Trac issue ID 406)
  * I can't get a new version of Phing through PEAR (original Trac issue ID 405)
  * Add fileset/filelist support to scp tasks (original Trac issue ID 402)
  * PHPUnitTask 'summary' formatter produces a long list of results (original Trac issue ID 401)
  * Support for Clover coverage XML (original Trac issue ID 400)
  * PhpDocumentorExternal stops in method constructArguments (original Trac issue ID 399)
  * Error using ResolvePath on Windows (original Trac issue ID 398)
  * DbDeployTask only looks for -- //@UNDO (requires space) (original Trac issue ID 397)
  * PDOSQLExecTask requires both fileset and filelist, rather than either or (original Trac issue ID 396)
  * PharPackageTask fails to compress files (original Trac issue ID 395)
  * Fix differences in zip and tar tasks (original Trac issue ID 394)
  * prefix parameter for tar task (original Trac issue ID 393)
  * Docs: PharPackageTask 'compress' attribute wrong (original Trac issue ID 391)
  * Code coverage shows incorrect results Part2 (original Trac issue ID 389)
  * Beautify directory names in zip archives (original Trac issue ID 388)
  * IoncubeEncoderTask noshortopentags (original Trac issue ID 387)
  * PhpCpd output to screen (original Trac issue ID 386)
  * Directory ignored in PhpCpdTask.php (original Trac issue ID 385)
  * Add prefix parameter to ZipTask (original Trac issue ID 382)
  * FtpDeployTask: invalid default transfer mode (original Trac issue ID 381)
  * How to use PhpDocumentorExternalTask (original Trac issue ID 380)
  * PHPUnit error handler issue (original Trac issue ID 379)
  * PHPUnit task bootstrap file included too late (original Trac issue ID 378)
  * Code coverage shows incorrect results (original Trac issue ID 377)
  * ReplaceToken boolean problems (original Trac issue ID 376)
  * error in docs for echo task (original Trac issue ID 375)
  * grammar errors (original Trac issue ID 373)
  * Use E_DEPRECATED (original Trac issue ID 372)
  * Can't build simple build.xml file (original Trac issue ID 367)
  * Bug in PHPCodeSnifferTask (original Trac issue ID 361)
  * &amp;&amp; transfers into & in new created task (original Trac issue ID 360)
  * startdir and 'current directory' not the same when build.xml not in current directory (original Trac issue ID 309)
  * Patch - xmlproperties Task (original Trac issue ID 268)
  * Resolve task class names with PEAR/ZEND/etc. naming convention (original Trac issue ID 204)
  * Excluded files may be included in Zip/Tar tasks (original Trac issue ID 137)

Oct. 20, 2009 - Phing 2.4.0 RC2
-------------------------------

  * Fatal error: Cannot redeclare class PHPUnit_Framework_TestSuite (original Trac issue ID 370)
  * Broken link in "Getting Started/More Complex Buildfile" (original Trac issue ID 366)
  * Phing 2.4rc1 via pear is not usable (original Trac issue ID 365)
  * 2.4.0-rc1 download links broken (original Trac issue ID 364)
  * PHPUnit task fails with formatter type 'xml' (original Trac issue ID 363)
  * 403 for Documentation (User Guide) Phing HEAD (original Trac issue ID 359)
  * PDOSQLExecTask should accept filelist subelement (original Trac issue ID 355)
  * Add API documentation (original Trac issue ID 352)

Sep. 14, 2009 - Phing 2.4.0 RC1
-------------------------------

  * Can't get phpunit code coverage to export as XML (original Trac issue ID 362)
  * Bug in PHPCodeSnifferTask (original Trac issue ID 361)
  * SvnLastRevisionTask fails when locale != EN (original Trac issue ID 357)
  * Documentation for tasks Chmod and Chown (original Trac issue ID 356)
  * JslLint task fails to escape shell argument (original Trac issue ID 349)
  * PHPUnit / Coverage tasks do not deal with bootstrap code (original Trac issue ID 347)
  * Phing ignores public static array named $browsers in Selenium tests (original Trac issue ID 344)
  * custom-made re-engine in SelectorUtils is awful slow (original Trac issue ID 342)
  * PHAR signature setting (original Trac issue ID 339)
  * Use intval to loop through files (original Trac issue ID 336)
  * XmlLogger doesn't ensure proper ut8 encoding of log messages (original Trac issue ID 333)
  * Conditions: uptodate does not work (original Trac issue ID 332)
  * UpToDateTask documentation says that nested FileSet tags are allowed (original Trac issue ID 331)
  * "DirectoryScanner cannot find a folder/file named ""0"" (zero)" (original Trac issue ID 330)
  * Add revision to svncheckout and svnupdate (original Trac issue ID 326)
  * "<filterchain id=""xxx""> and <filterchain refid=""xxx""> don't work" (original Trac issue ID 325)
  * phpdoc task not parsing and including  RIC files in documentation output (original Trac issue ID 322)
  * Simpletest sometimes reports an undefined variable (original Trac issue ID 319)
  * PhpCodeSnifferTask lacks of haltonerror and haltonwarning attributes (original Trac issue ID 317)
  * Make haltonfailure attribute for ZendCodeAnalyzerTask (original Trac issue ID 316)
  * SimpleTestXMLResultFormatter (original Trac issue ID 312)
  * Fileset support for the TouchTask? (original Trac issue ID 311)
  * Replaceregexp filter works in Copy task but not Move task (original Trac issue ID 307)
  * Command-line option to output the <target> description attribute text (original Trac issue ID 306)
  * Documentation of Task Tag SimpleTest (original Trac issue ID 303)
  * ExecTask should return command output as a property (different from passthru) (original Trac issue ID 300)
  * PhingCall crashes if an AdhocTask is defined (original Trac issue ID 299)
  * Svn copy task (original Trac issue ID 292)
  * Add facility for setting resolveExternals property of DomDocument object in XML related tasks (original Trac issue ID 290)
  * Undefined property in XincludeFilter class (original Trac issue ID 289)
  * Import Task fix/improvement (original Trac issue ID 282)
  * Add Phar support (task) to Phing (original Trac issue ID 280)
  * Add documentation to PHK package task (original Trac issue ID 279)
  * Add PHK package task (original Trac issue ID 278)
  * PhpCodeSnifferTask has mis-named class, patch included (original Trac issue ID 277)
  * PHPUnit 3.3RC1 error in phpunit task adding files to filter (original Trac issue ID 273)
  * [patch] ReplaceRegExp (original Trac issue ID 270)
  * Allow properties to be recursively named. (original Trac issue ID 269)
  * phpunit code coverage file format change (original Trac issue ID 263)
  * Archive_Zip fails to extract on Windows (original Trac issue ID 262)
  * UnZip task reports success on failure on Windows (original Trac issue ID 261)
  * Unneeded warning in Untar task (original Trac issue ID 259)
  * Ignore dead code in code coverage (original Trac issue ID 256)
  * Add extra debug resultformatter to the simpletest task (original Trac issue ID 254)
  * foreach on a fileset (original Trac issue ID 252)
  * Extend taskdef task to allow property file style imports (original Trac issue ID 248)
  * New task: Import (original Trac issue ID 247)
  * Phing test brocken but no failure entry if test case class has no test method (original Trac issue ID 246)
  * TAR task (original Trac issue ID 245)
  * Delete task won't delete all files (original Trac issue ID 243)
  * phing test successful while phpunit test is broken (original Trac issue ID 240)
  * Separate docs from phing package (original Trac issue ID 233)
  * File::exists() returns false on *existing* but broken symlinks (original Trac issue ID 231)
  * CopyTask shoul accept filelist subelement (original Trac issue ID 229)
  * <move> task doesn't support filters (original Trac issue ID 226)
  * Terminal output disappears and/or changes color (original Trac issue ID 222)
  * Support for copying symlinks as is (original Trac issue ID 221)
  * Make file perms configurable in copy task (original Trac issue ID 212)
  * Cache the results of PHPLintTask so as to not check unmodified files (original Trac issue ID 209)
  * "ExecTask attribute ""passthru"" to make use of the PHP function ""passthru""" (original Trac issue ID 187)
  * svn tasks doesn't work (original Trac issue ID 21)

Dec. 8, 2008 - Phing 2.3.3
--------------------------

  * <phpunit> task does not work (original Trac issue ID 314)
  * Incorrect PhpDoc package of SimpleTestResultFormatter (original Trac issue ID 313)
  * Incorrect error detecting in XSLT filter (original Trac issue ID 302)
  * Contains condition fails on case-insensitive checks (original Trac issue ID 293)
  * The release package is not the one as the version(2.3.2) suppose to be (original Trac issue ID 291)

Oct. 16, 2008 - Phing 2.3.2
---------------------------

  * Problem with the Phing plugin with Hudson CI Tool (original Trac issue ID 296)
  * Comment syntax for dbdeploy violates standard (original Trac issue ID 288)

Oct. 16, 2008 - Phing 2.3.1
---------------------------

  * DateSelector.php bug (original Trac issue ID 287)
  * dbdeploy failes with MySQL strict mode (original Trac issue ID 286)
  * Syntax error in dbdeploy task (original Trac issue ID 285)
  * XSL Errors in coverage-report task (original Trac issue ID 284)
  * AnsiColorLogger should not be final (original Trac issue ID 275)
  * PHPUnit 3.3RC1 incompatibility with code coverage (original Trac issue ID 274)
  * Using CDATA with ReplaceTokens values (original Trac issue ID 272)
  * Warning on iterating over empty keys (original Trac issue ID 271)
  * Illeal use of max() with empty array (original Trac issue ID 264)
  * Error processing reults: SQLSTATE [HY000]: General error: 2053 when executing inserts or create statements. (original Trac issue ID 260)
  * getPhingVersion + printVersion should be public static (original Trac issue ID 258)
  * Timestamp in Phing Properties for Echo etc (original Trac issue ID 255)
  * CCS nav bug on PHING.info site (original Trac issue ID 253)
  * debug statement in Path datatype for DirSet (original Trac issue ID 251)
  * See failed tests in console (original Trac issue ID 249)
  * Phing pear install nor working (original Trac issue ID 244)
  * Log incomplete and skipped tests for phpunit3 (original Trac issue ID 242)
  * FtpDeployTask reports FTP port as FTP server on error (original Trac issue ID 241)
  * ExecTask shows no output from running command (original Trac issue ID 239)
  * Bug in SummaryPHPUnit3ResultFormatter (original Trac issue ID 238)
  * Several PHP errors in XSLTProcessor (original Trac issue ID 237)
  * Do not show passwords for svn in log (original Trac issue ID 236)
  * typo in foreach task documentation (original Trac issue ID 234)
  * Fatal error: Call to undefined method PHPUnit2_Framework_TestResult::skippedCount() in /usr/local/lib/php/phing/tasks/ext/phpunit/PHPUnitTestRunner.php on line 120 (original Trac issue ID 230)
  * simpletestformaterelement bad require (original Trac issue ID 227)
  * Missing Software Dependence in documentation (original Trac issue ID 225)
  * Path class duplicates absolute path on subsequent path includes (original Trac issue ID 224)
  * AnsiColorLogger colors cannot be changed by build.properties (original Trac issue ID 220)
  * Add new chown task (original Trac issue ID 219)
  * Clear support of PHPUnit versions (original Trac issue ID 218)
  * Memory limit in phpdoc (original Trac issue ID 217)
  * output messages about errors and warnings in JslLint task (original Trac issue ID 216)
  * boolean attributes of task PhpCodeSniffer are wrong (original Trac issue ID 215)
  * PhpCodeSnifferTask should be able to output file (original Trac issue ID 214)
  * Error in documentation task related to copy task (original Trac issue ID 213)
  * XSLT does not handle multiple testcase nodes for the same test method (original Trac issue ID 211)
  * Reworked PhpDocumentorExternalTask (original Trac issue ID 210)
  * ReplaceRegexp problem with newline as replace string (original Trac issue ID 208)
  * PhpLintTask: optional use a different PHP interpreter (original Trac issue ID 207)
  * Installation guide out of date (phing fails to run) (original Trac issue ID 206)
  * AvailableTask::_checkResource ends up with an exception if resource isn't found. (original Trac issue ID 205)
  * ExecTask returnProperty (original Trac issue ID 203)
  * Add PHP_CodeSniffer task (original Trac issue ID 202)
  * "Improve Phing's ability to work as an ""embedded"" process" (original Trac issue ID 201)
  * Additional attribute for SvnUpdateTask (original Trac issue ID 200)
  * Invalid error message in delete task when deleting directory fails. (original Trac issue ID 199)
  * PDO SQL exec task unable to handle multi-line statements (original Trac issue ID 198)
  * phing delete task sometimes fails to delete file that could be deleted (original Trac issue ID 197)
  * SvnLastRevisionTask fails if Subversion is localized (Spanish) (original Trac issue ID 195)
  * haltonincomplete attribute for phpunit task (original Trac issue ID 194)
  * Manifest Task (original Trac issue ID 193)
  * Error when skip test (original Trac issue ID 192)
  * Akismet says content is spam (original Trac issue ID 191)
  * Add test name in printsummary in PHPUnit task (original Trac issue ID 190)
  * PHPUnit_MAIN_METHOD defined more than once (original Trac issue ID 185)
  * PlainPHPUnit3ResultFormatter filteres test in stack trace (original Trac issue ID 184)
  * Undefined variable in PhingTask.php (original Trac issue ID 183)
  * Undefined variable in  SummaryPHPUnit3ResultFormatter (original Trac issue ID 182)
  * PhingCallTask should call setHaltOnFailure (original Trac issue ID 181)
  * Add documentation for TidyFilter (original Trac issue ID 179)
  * printsummary doens work in PHP Unit task (original Trac issue ID 178)
  * Only write ConfigurationExceptions to stdout (original Trac issue ID 177)
  * Cleanup installation documentation. (original Trac issue ID 176)
  * passing aarguments to phing (original Trac issue ID 175)
  * Spurious PHP Error from XSLT Filter (original Trac issue ID 169)
  * unable to include phpdocumentor.ini in PHPDoc-Task (original Trac issue ID 150)
  * FTP upload task (original Trac issue ID 15)

Nov. 3, 2007 - Phing 2.3.0
--------------------------

  * Add differentiation for build loggers that require explicit streams to be set (original Trac issue ID 174)
  * Add 'value' alias to XSLTParam type. (original Trac issue ID 173)
  * broken phpunit2-frames.xsl (original Trac issue ID 172)
  * Allow results from selector to be loosely type matched to true/false (original Trac issue ID 171)
  * SvnLastRevisionTask cannot get SVN revision number on single file (original Trac issue ID 170)
  * XincludeFilter PHP Error (original Trac issue ID 168)
  * Add new formatter support for PDOSQLExecTask (original Trac issue ID 167)
  * Change CreoleTask to use <creole> tagname instead of <sql> (original Trac issue ID 166)
  * Add support for PHPUnit_Framework_TestSuite subclasses in fileset of test classes (original Trac issue ID 165)
  * Failed build results in empty log.xml (original Trac issue ID 164)
  * Add stripwhitespace filter (original Trac issue ID 163)
  * Add @pattern alias for @name in <fileset> (original Trac issue ID 162)
  * phing/etc directory missing (breaking PHPUnit) (original Trac issue ID 161)
  * Fatal error in PDOSQLExecTask when using filesets (original Trac issue ID 157)
  * <delete> fails when it encounters symlink pointing to non-writable file (original Trac issue ID 155)
  * Suggestion to add attribute to PDOSQLExecTask for fetch_style (original Trac issue ID 154)
  * sqlite select failure (original Trac issue ID 153)
  * result of PHP-Unit seems to be incorrect (original Trac issue ID 152)
  * add group-option to PHPUnit-Task (original Trac issue ID 151)
  * using TestSuites in fileset of PHPUnit-Task (original Trac issue ID 149)
  * remove dependency to PEAR in PHPUnit-Task (original Trac issue ID 148)
  * Illegal offset type PHP notice in CopyTask (original Trac issue ID 146)
  * Example for PhpDocumentor task has typographical errors and a wrong attribute. (original Trac issue ID 143)
  * SvnCheckout task only makes non-recursive checkouts. (original Trac issue ID 142)
  * Add 'recursive' attribute to svncheckout task. (original Trac issue ID 141)
  * Attribute os of ExecTask is not working (original Trac issue ID 136)
  * add source file attribute for code coverage xml report (original Trac issue ID 135)
  * Error in documenation: AppendTask (original Trac issue ID 133)
  * Typo in documentation (original Trac issue ID 129)
  * <pearpkg2> is missing in the doc completely (original Trac issue ID 128)
  * Error in documentation (original Trac issue ID 127)
  * Typo in documentation (original Trac issue ID 126)
  * PearPackage2Task Replacements don't seem to work (original Trac issue ID 122)
  * BUILD FAILED use JsLintTask (original Trac issue ID 121)
  * PhpDocumentorTask fails when trying to use parsePrivate attribute. (original Trac issue ID 119)
  * custom tasks have this->project == null (original Trac issue ID 118)
  * CoverageSetupTask and autoloaders (original Trac issue ID 117)
  * Test unit don't report notice or strict warnings (original Trac issue ID 116)
  * "Add ""errorproperty"" attribute to PhpLintTask" (original Trac issue ID 110)
  * SvnLastRevisionTask doesn't work with repositoryUrl (original Trac issue ID 107)
  * "document ""haltonfailure"" attribute for phplint task" (original Trac issue ID 106)
  * FileSystemUnix::normalize method: Improve handling (original Trac issue ID 105)
  * delete dir and mkdir are incompatible (original Trac issue ID 97)
  * Inconsistent newlines in PHP files (original Trac issue ID 92)
  * Improve detection for PHPUnit3 (original Trac issue ID 91)
  * "XmlLogger improperly handling ""non-traditional"" buildfile execution paths" (original Trac issue ID 83)
  * Error when use markTestIncomplete in test (original Trac issue ID 82)
  * Allow escaped dots in classpaths (original Trac issue ID 79)
  * (SVN doc) ${phing.version} and ${php.version} are different! (original Trac issue ID 78)
  * taskdef doesn't support fileset (original Trac issue ID 77)
  * Overhaul PhpDocumentor task (original Trac issue ID 76)
  * files excluded by fileset end up in .tgz but not .zip (original Trac issue ID 75)
  * Phing commandline args don't support quoting / spaces (original Trac issue ID 74)
  * Semantical error in PhingFile::getParent() (original Trac issue ID 73)
  * "Remove use of getProperty(""line.separator"") in favor of PHP_EOL" (original Trac issue ID 72)
  * "Add ""-p"" alias for project help" (original Trac issue ID 71)
  * Create Project class constants for log levels (replacing PROJECT_MSG_*) (original Trac issue ID 70)
  * mkdir and delete tasks don't work properly together (original Trac issue ID 69)
  * Xinclude filter (original Trac issue ID 68)
  * Add PDO SQL execution task (original Trac issue ID 67)
  * Incorrectly set PHP_CLASSPATH in phing.bat (original Trac issue ID 66)
  * Convert all loggers/listeners to use streams (original Trac issue ID 65)
  * Build listeners currently not working (original Trac issue ID 64)
  * Configured -logger can get overridden (original Trac issue ID 63)
  * phing.buildfile.dirname built-in property (original Trac issue ID 62)
  * Path::listPaths() broken for DirSet objects. (original Trac issue ID 58)
  * FileList.getListFile method references undefined variable (original Trac issue ID 57)
  * TaskHandler passing incorrect param to ProjectConfigurator->configureId() (original Trac issue ID 56)
  * _makeCircularException seems to have an infinite loop (original Trac issue ID 53)
  * \<match>-syntax does not work correctly with preg_*() (original Trac issue ID 52)
  * Cannot get phing to work with PHPUnit 3 (original Trac issue ID 51)
  * Supported PHPUnit2_Framework_TestSuite and PHPUnit2_Extensions_TestSetup sub-classes for the PHPUnit2Task and CoverageReportTask tasks (original Trac issue ID 48)
  * Implement changes to use PHPUnit2 3.0 code coverage information (original Trac issue ID 33)
  * Description about integrating into CruiseControl (original Trac issue ID 22)

Aug. 21, 2006 - Phing 2.2.0
---------------------------

  * Refactored parser to support many tags as children of base <project> tag (HL)
  * Added new IfTask (HL)
  * Added "spawn" attribute to ExecTask (only applies to *nix)
  * Several bugfixes & behavior imporvements to ExecTask (HL, MR, Ben Gollmer)
  * Bugfixes & refactoring for SVNLastRevisionTask (MR, Knut Urdalen)
  * Fixed reference copy bug (HL, Matthias Pigulla)
  * Added SvnExportTask (MR)
  * Added support for FileList in DeleteTask. (HL)
  * Added support for using setting Properties using CDATA value of <property> tag. (HL)
  * Added ReferenceExistsCondition (Matthias Pigulla)
  * Added Phing::log() static method & integrated PHP error handling with Phing logging (HL)
  * Added new task to run the ionCube Encoder (MR)
  * Added new HTML Tidy filter (HL)
  * Added PhpLintTask (Knut Urdalen)
  * Added XmlLintTask (Knut Urdalen)
  * Added ZendCodeAnalyzerTask (Knut Urdalen)
  * Removed CoverageFormatter class (MR). NOTE: This changes the usage of the collection of PHPUnit2 code coverage reports, see the updated documentation for the CoverageSetupTask
  * Added Unzip and Untar tasks contributed by Joakim Bodin
  * , [49] Fixed bugs in TarTask related to including empty directories (HL) (original Trac issue ID 8)
  * Fixed bug related to copying empty dirs. (HL) (original Trac issue ID 44)
  * Fixed PHPUnit2 tasks to work with PHPUnit2-3.0.0 (MR) (original Trac issue ID 32)
  * Fixed bug with using PHPDocumentor 1.3.0RC6 (MR) (original Trac issue ID 31)
  * Fixed top-level (no target) IfTask behavior (Matthias Pigulla) (original Trac issue ID 43)
  * Removed some lingering E_STRICT errors, bugs with 5.1.x and PHP >= 5.0.5 (HL) (original Trac issue ID 41)
  * Fixed 'phing' script to also run on non-bash unix /bin/sh  (original Trac issue ID 25)
  * Numerous documentation improvements by many members of the community (Thanks!)
  
Sept. 18, 2005 - Phing 2.1.1
----------------------------

  * Added support for specifying 4-char mask (e.g. 1777) to ChmodTask. (Hans Lellelid)
  * Added .svn files to default excludes in DirectoryScanner.
  * Updated PHPUnit2 BatchTest to use class detection and non-dot-path loader. (Michiel Rook)
  * Added support for importing non dot-path files (Michiel Rook)
  * Add better error message when build fails with exception (Hans Lellelid)
  * Fixed runtime error when errors were encountered in AppendTask (Hans Lellelid)

June 17, 2005 - Phing 2.1.0
---------------------------

  * Renamed File -> PhingFile to avoid namespace collisions (Michiel Rook)
  * Add ZipTask to create .zip files (Michiel Rook)
  * Removed redudant logging of build errors in Phing::start() (Michiel Rook)
  * Added tasks to execute PHPUnit2 testsuites and generate coverage and test reports. (Michiel Rook, Sebastian Bergmann)
  * Added SvnLastRevisionTask that stores the number of the last revision of a workingcopy in a property. (Michiel Rook)
  * Added MailTask that sends a message by mail() (Michiel Rook, contributed by Francois Harvey)
  * New IncludePathTask (<includepath/>) for adding values to PHP's include_path. (Hans Lellelid)
  * Fix to Phing::import() to *not* attempt to invoke __autoload() in class_exists() check. (Hans Lellelid)
  * Fixed AppendTask to allow use of only <fileset> as source. (Hans Lellelid)
  * Removed dependency on posix, by changing posix_uname to php_uname if needed. (Christian Stocker)
  * Fixed issues: (Michiel Rook)
  * ExtendedFileStream does not work on Windows (original Trac issue ID 11)
  * CoverageFormatter problem on Windows (original Trac issue ID 12)
  * DOMElement warnings in PHPUnit2 tasks (original Trac issue ID 13)
  * RuntimeException conflicts with SPL class (original Trac issue ID 14)
  * It is not possible to execute it with PHP5.1 (original Trac issue ID 15)
  * Add Passthru option to ExecTask (original Trac issue ID 16)
  * Blank list on foreach task will loop once (original Trac issue ID 17)
  * Problem with <formatter outfile="..."> (original Trac issue ID 19)
  * Phpunit2report missing XSL stylesheets (original Trac issue ID 20)
  * Warnings when output dir does not exist in PHPUnit2Report (original Trac issue ID 21)

Oct 16, 2004 - Phing 2.0.0
--------------------------

  * Minor fixes to make Phing run under E_STRICT/PHP5.
  * Fix to global/system properties not being set in project. (Matt Zandstra)
  * Fixes to deprecated return by reference issues w/ PHP5.0.0

June 8, 2004 - Phing 2.0.0b3
----------------------------

  * Brought up-to-date w/ PHP5.0.0RC3
  * Fixed several bugs in ForeachTask
  * Fixed runtime errors and incomplete inheriting of properties in PhingTask
  * Added <fileset> support to AppendTask

March 19, 2004 - Phing 2.0.0b2
------------------------------

  * Brought up-to-date w/ PHP5.0.0RC1 (Hans)
  * Fixed bug in seting XSLT params using XSLTask (Hans, Jeff Moss)
  * Fixed PHPUnit test framework for PHPUnit-2.0.0alpha3
  * Added "Adhoc" tasks, which allow for defining PHP task or type classes within the buildfile. (Hans)
  * Added PhpEvalTask which allows property values to be set to simple PHP evaluations or the results of function/method calls. (Hans)
  * Added new phing.listener.PearLogger listener (logger).  Also, the -logfile arg is now supported. (Hans)
  * Fixed broken ForeachTask task.  (Manuel)

Dec 24, 2003 - Phing 2.0.0b1
----------------------------

  * Added PEAR installation framework & ability to build Phing into PEAR package.
  * Added TarTask using PEAR Archive_Tar
  * Added PearPackageTask which creates a PEAR package.xml (using PEAR_PackageFileManager).
  * Added ResolvePathTask which converts relative paths into absolute paths.
  * Removed System class, due to namespace collision w/ PEAR.
  * Basic "working?" tests performed with all selectors.
  * Added selectors:  TypeSelector, ContainsRegexpSelector
  * CreoleSQLExec task is now operational.
  * Corrected non-fatal bugs in: DeleteTask, ReflexiveTask
  * All core Phing classes now in PHP5 syntax (no "var" used, etc.)
  * CopyTask will not stop build execution if a file cannot be copied (will log and continue to next file).
  * New abstract MatchingTask task makes it easier to create your own tasks that use selectors.
  * Removed redundant calls in DirectoryScanner (<fileset> scanning now much faster).
  * Fixed fatal errors in File::equals()

Nov 24, 2003 - Phing 2.0.0a2
----------------------------

  * Fixed ReplaceTokens filter to correctly replace matched tokens
  * Changed "project.basedir" property to be absolute path of basedir
  * Made IntrospectionHelper more tollerant of add*() and addConfigured*() signatures
  * New CvsTask and CvsPassTask for working with CVS repositories
  * New TranslateGettext filter substitutes _("hello!") with "hola!" / "bonjour!" / etc.
  * More consistent use of classhints to enable auto-casting by IntrospectionHelper
  * Fixed infinite loop bug in FileUtils::normalize() for paths containing "/./"
  * Fixed bug in CopyFile/fileset that caused termination of copy operation on encounter of unreadable file

Nov 6, 20003 - Phing 2.0.0a1
----------------------------

  * First release of Phing 2, an extensive rewrite and upgrade.
  * Refactored much of codebase, using new PHP5 features (e.g. Interfaces, Exceptions!)
  * Many, many, many bugfixes to existing functionality
  * Restructuring for more intuitive directory layout, change the parser class names.
  * Introduction of new tasks: AppendTask, ReflexiveTask, ExitTask, Input, PropertyPrompt
  * Introduction of new types: Path, FileList, DirSet, selectors, conditions
  * Introduction of new filters: ReplaceRegexp
  * Introduction of new logger: AnsiColorLogger
  * Many features from ANT 1.5 added to existing Tasks/Types
  * New "Register Slot" functionality allows for tracking "inner" dynamic variables.
