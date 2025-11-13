<?php

class m251113_084921_categories_table extends CDbMigration
{
	public function up()
	{
        $this->createTable('category', array(
            'id' => 'pk',
            'name' => 'string NOT NULL',
        ));
	}

	public function down()
	{
        $this->dropTable('category');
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