from gtts import gTTS
vocabList = open("vocab_a1_bn.txt","r")
count = 0
language = 'bn'
for line in vocabList:
	count += 1
	mytext = format(line.strip())
	print(mytext)
	myobj = gTTS(text=mytext, lang=language, slow=True)
	myobj.save("speech_bn/" + mytext + ".mp3")
vocabList.close()
