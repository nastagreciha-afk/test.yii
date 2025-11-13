<?php

class m251113_085029_tags_table extends CDbMigration
{
	public function up()
	{
        $this->createTable('tag', array(
            'id' => 'pk',
            'name' => 'string NOT NULL',
        ));
	}

	public function down()
	{
        $this->dropTable('tag');
	}

	/*
	// Use safeUp/safeDown to do migration with transaction
	public function safeUp()
	{
	}

	public function safeDown()
	{
	}
	*/
}